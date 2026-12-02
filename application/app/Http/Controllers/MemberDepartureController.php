<?php

namespace App\Http\Controllers;

use App\Models\LoanApplication;
use App\Models\Membership;
use App\Models\MembershipDeparture;
use App\Models\User;
use App\Services\AccountAccess;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class MemberDepartureController extends Controller
{
    public function index(): View
    {
        return view('members.departures-index', [
            'departures' => MembershipDeparture::with('membership.person')
                ->orderByRaw('CASE WHEN status = ? THEN 0 ELSE 1 END', ['pending'])->latest('id')->paginate(15),
        ]);
    }

    public function show(Request $request, Membership $membership): View
    {
        $user = $request->user();
        abort_unless($user->canViewMembership($membership), 404);
        $pending = $membership->departures()->where('status', 'pending')->exists();

        return view('members.departure', [
            'membership' => $membership->load('person'),
            'departures' => $membership->departures()->latest('id')->paginate(15),
            'canRequest' => $user->role === 'member' && $membership->canRequestDeparture() && ! $pending,
            'canResolve' => $user->role === 'cooperative_admin',
            'blockers' => $user->role === 'cooperative_admin' && $pending ? $this->blockers($membership) : [],
        ]);
    }

    public function store(Request $request, Membership $membership, AuditService $audit): RedirectResponse
    {
        abort_unless($request->user()->canViewMembership($membership), 404);
        $data = $request->validateWithBag('departure', ['reason' => ['required', 'string', 'min:8', 'max:500']], [
            'reason.required' => 'Indica por qué solicitas la desvinculación.',
            'reason.min' => 'Escribe al menos 8 caracteres para explicar el motivo.',
        ]);

        DB::transaction(function () use ($request, $membership, $data, $audit): void {
            $membership = Membership::lockForUpdate()->findOrFail($membership->id);
            if (! $membership->canRequestDeparture()) {
                throw ValidationException::withMessages(['reason' => 'La membresía no admite una solicitud de desvinculación.'])->errorBag('departure');
            }
            if ($membership->departures()->where('status', 'pending')->exists()) {
                throw ValidationException::withMessages(['reason' => 'Ya tienes una solicitud de desvinculación pendiente.'])->errorBag('departure');
            }
            $departure = $membership->departures()->create($data + ['user_id' => $request->user()->id, 'status' => 'pending']);
            $audit->record('membership.departure_requested', $departure, ['membership_id' => $membership->id]);
        });

        return to_route('members.departure.show', $membership)->with('success', 'Se registró tu solicitud de desvinculación.');
    }

    public function resolve(Request $request, Membership $membership, MembershipDeparture $departure, AccountAccess $access, AuditService $audit): RedirectResponse
    {
        abort_unless($request->user()->canViewMembership($membership) && $departure->membership_id === $membership->id, 404);
        $data = $request->validateWithBag('departure', [
            'status' => ['required', Rule::in(['approved', 'rejected'])],
            'resolution' => ['required', 'string', 'min:8', 'max:500'],
            'confirmed' => ['exclude_unless:status,approved', 'accepted'],
        ], [
            'resolution.required' => 'Indica el motivo de la decisión.',
            'resolution.min' => 'Escribe al menos 8 caracteres para explicar el motivo.',
            'confirmed.accepted' => 'Confirma que la aprobación revoca el acceso del socio.',
        ]);

        DB::transaction(function () use ($request, $membership, $departure, $data, $access, $audit): void {
            $membership = Membership::lockForUpdate()->findOrFail($membership->id);
            $departure = $membership->departures()->findOrFail($departure->id);
            if ($departure->status !== 'pending') {
                throw ValidationException::withMessages(['status' => 'La solicitud ya fue resuelta.'])->errorBag('departure');
            }

            if ($data['status'] === 'approved') {
                if (! $membership->canRequestDeparture()) {
                    throw ValidationException::withMessages(['status' => 'El estado actual de la membresía no permite desvincularla.'])->errorBag('departure');
                }
                if ($blockers = $this->blockers($membership)) {
                    throw ValidationException::withMessages(['status' => $blockers])->errorBag('departure');
                }

                $previous = $membership->status;
                $membership->update(['status' => 'withdrawn', 'decision_reason' => $data['resolution']]);
                $users = User::where('cooperative_id', $membership->cooperative_id)->where('person_id', $membership->person_id)
                    ->where('role', 'member')->lockForUpdate()->get();
                foreach ($users as $user) {
                    $access->revoke($user);
                }
                $audit->record('membership.status_changed', $membership, [
                    'before' => $previous, 'after' => 'withdrawn', 'reason' => $data['resolution'], 'departure_id' => $departure->id,
                ]);
            }

            $departure->update([
                'status' => $data['status'], 'resolution' => $data['resolution'],
                'resolved_by' => $request->user()->id, 'resolved_at' => now(),
            ]);
            $audit->record('membership.departure_resolved', $departure, ['membership_id' => $membership->id, 'status' => $departure->status]);
        });

        $message = $data['status'] === 'approved'
            ? 'La membresía fue desvinculada y se revocó el acceso del socio.'
            : 'Se registró el rechazo. La membresía no cambió.';

        return to_route('members.departure.show', $membership)->with('success', $message);
    }

    /** @return list<string> */
    private function blockers(Membership $membership): array
    {
        $blockers = [];
        if ($membership->savingsAccounts()->where('balance', '!=', 0)->exists()) {
            $blockers[] = 'Liquida el saldo de todas las cuentas de ahorro antes de aprobar.';
        }
        if ($membership->loanApplications()->whereIn('status', LoanApplication::OPEN_STATUSES)->whereDoesntHave('loan')->exists()) {
            $blockers[] = 'Resuelve las solicitudes de préstamo pendientes antes de aprobar.';
        }
        if ($membership->loanApplications()->whereHas('loan', fn ($loan) => $loan
            ->where('status', '!=', 'paid')->orWhere('outstanding_balance', '!=', 0)->orWhereHas('unpaidInstallments'))->exists()) {
            $blockers[] = 'Liquida los préstamos con cuotas o saldos pendientes antes de aprobar.';
        }

        return $blockers;
    }
}
