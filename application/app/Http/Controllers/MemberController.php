<?php

namespace App\Http\Controllers;

use App\Models\Membership;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function show(Request $request, Membership $membership): View
    {
        $user = $request->user();
        abort_unless($user->canViewMembership($membership), 404);

        $canManage = $user->hasAnyRole('cooperative_admin', 'platform_admin');
        $canAddNote = $user->hasAnyRole('cooperative_admin', 'loan_officer');

        return view('members.show', [
            'membership' => $membership->load('person'),
            'canManage' => $canManage,
            'canEdit' => $canManage && $this->canEditProfile($user, $membership),
            'canAddNote' => $canAddNote,
            'accounts' => $user->hasAnyRole('cooperative_admin', 'cashier', 'auditor', 'member')
                ? $membership->savingsAccounts()->orderBy('account_number')->paginate(10, pageName: 'cuentas')->withQueryString()
                : null,
            'applications' => ! $user->isPlatformAdmin()
                ? $membership->loanApplications()->with(['product', 'loan'])->latest('id')->paginate(10, pageName: 'creditos')->withQueryString()
                : null,
            'notes' => $canAddNote || $user->role === 'auditor'
                ? $membership->notes()->with('author')->latest('id')->paginate(10, pageName: 'notas')->withQueryString()
                : null,
            'corrections' => $user->hasAnyRole('cooperative_admin', 'member', 'auditor')
                ? $membership->correctionRequests()->latest('id')->paginate(10, pageName: 'correcciones')->withQueryString()
                : null,
        ]);
    }

    public function update(Request $request, Membership $membership, AuditService $audit): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->canViewMembership($membership), 404);
        $message = 'Solo la administración de la plataforma puede editar una ficha compartida por varias cooperativas.';
        abort_unless($this->canEditProfile($user, $membership), 403, $message);

        $data = $request->validateWithBag('profile', [
            'document_number' => ['required', 'string', 'max:30', Rule::unique('people')->ignore($membership->person_id)],
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'birth_date' => ['nullable', 'date_format:Y-m-d', 'before_or_equal:today'],
            'address' => ['nullable', 'string', 'max:255'],
            'monthly_income' => ['required', 'numeric', 'min:0', 'max:999999999999.99', 'decimal:0,2'],
        ]);

        DB::transaction(function () use ($audit, $data, $membership, $message, $user): void {
            $person = $membership->person()->lockForUpdate()->firstOrFail();
            abort_unless($this->canEditProfile($user, $membership), 403, $message);
            $person->fill($data);

            if ($person->isDirty()) {
                $fields = array_keys($person->getDirty());
                $person->save();
                $audit->record('membership.updated', $membership, ['fields' => $fields]);
            }
        });

        return to_route('members.show', $membership)->with('success', 'Los datos del socio fueron actualizados.');
    }

    public function storeNote(Request $request, Membership $membership, AuditService $audit): RedirectResponse
    {
        abort_unless($request->user()->canViewMembership($membership), 404);
        $data = $request->validate(['body' => ['required', 'string', 'max:2000']]);

        DB::transaction(function () use ($audit, $data, $membership, $request): void {
            $note = $membership->notes()->create([
                'cooperative_id' => $membership->cooperative_id,
                'user_id' => $request->user()->id,
                'body' => $data['body'],
            ]);
            $audit->record('membership.note_added', $membership, ['note_id' => $note->id]);
        });

        return to_route('members.show', $membership)->with('success', 'La nota interna fue agregada.');
    }

    public function changeStatus(Request $request, Membership $membership, AuditService $audit): RedirectResponse
    {
        $data = $request->validateWithBag('membershipStatus', [
            'status' => ['required', Rule::in(array_keys(Membership::STATUS_LABELS))],
            'reason' => ['required', 'string', 'min:8', 'max:500'],
        ], ['reason.required' => 'Indica el motivo de la decisión.']);
        DB::transaction(function () use ($membership, $data, $audit): void {
            $membership = Membership::lockForUpdate()->findOrFail($membership->id);
            if (! in_array($data['status'], Membership::STATUS_TRANSITIONS[$membership->status] ?? [], true)) {
                throw ValidationException::withMessages(['status' => 'La transición ya no está disponible.'])->errorBag('membershipStatus');
            }
            $previous = $membership->status;
            $membership->update([
                'status' => $data['status'], 'decision_reason' => $data['reason'],
                'joined_at' => $membership->joined_at ?? ($data['status'] === 'active' ? today() : null),
            ]);
            $audit->record('membership.status_changed', $membership, ['before' => $previous, 'after' => $data['status'], 'reason' => $data['reason']]);
        });

        return to_route('members.show', $membership)->with('success', 'La decisión de membresía quedó registrada.');
    }

    private function canEditProfile(User $user, Membership $membership): bool
    {
        return $user->isPlatformAdmin() || ! Membership::withoutGlobalScope('cooperative')
            ->where('person_id', $membership->person_id)
            ->where('cooperative_id', '!=', $membership->cooperative_id)
            ->exists();
    }
}
