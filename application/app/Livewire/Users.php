<?php

namespace App\Livewire;

use App\Models\Membership;
use App\Models\User;
use App\Services\AccountAccess;
use App\Services\AuditService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class Users extends Component
{
    public const STAFF_ROLES = ['cashier' => 'Cajero', 'loan_officer' => 'Oficial de crédito', 'auditor' => 'Auditor', 'cooperative_admin' => 'Administrador'];

    public string $name = '';

    public string $email = '';

    public string $role = 'cashier';

    public ?int $membershipId = null;

    public array $roleChanges = [];

    public function save(AuditService $audit, AccountAccess $access): void
    {
        abort_unless(auth()->user()->role === 'cooperative_admin', 403);
        $data = $this->validate([
            'name' => ['required_unless:role,member', 'nullable', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'in:cooperative_admin,loan_officer,cashier,auditor,member'],
            'membershipId' => ['required_if:role,member', 'nullable', 'integer'],
        ]);
        $link = DB::transaction(function () use ($data, $audit, $access): string {
            $membership = $data['role'] === 'member' ? Membership::with('person')->where('status', 'active')->lockForUpdate()->find($data['membershipId']) : null;
            if ($data['role'] === 'member' && (! $membership || $this->localUsers()->where('person_id', $membership->person_id)->exists())) {
                throw ValidationException::withMessages(['membershipId' => 'Selecciona un socio activo que aún no tenga acceso.']);
            }
            $user = User::create([
                'name' => $membership?->person->full_name ?? $data['name'], 'email' => $data['email'], 'role' => $data['role'],
                'person_id' => $membership?->person_id, 'cooperative_id' => auth()->user()->cooperative_id,
                'password' => Str::random(64), 'active' => true,
            ]);
            $audit->record('user.invited', $user, ['role' => $user->role]);

            return $access->setupLink($user);
        });
        $this->reset(['name', 'email', 'membershipId']);
        session()->flash('success', 'El acceso fue creado. Comparte el enlace solo con la persona invitada.');
        session()->flash('setup_link', $link);
    }

    public function toggle(int $id, AuditService $audit, AccountAccess $access): void
    {
        abort_unless(auth()->user()->role === 'cooperative_admin', 403);
        DB::transaction(function () use ($id, $audit, $access): void {
            $user = $this->localUsers()->whereKeyNot(auth()->id())->findOrFail($id);
            $membership = $user->role === 'member' ? Membership::where('person_id', $user->person_id)->lockForUpdate()->first() : null;
            $user = $this->localUsers()->whereKeyNot(auth()->id())->lockForUpdate()->findOrFail($id);
            if ($user->active) {
                $access->revoke($user);
            } else {
                if ($membership?->status === 'withdrawn') {
                    throw ValidationException::withMessages(['userStatus' => 'No puedes reactivar el acceso de un socio desvinculado.']);
                }
                $user->update(['active' => true]);
            }
            $audit->record('user.status_changed', $user, ['active' => $user->active]);
        });
    }

    public function issueSetupLink(int $id, AccountAccess $access, AuditService $audit): void
    {
        abort_unless(auth()->user()->role === 'cooperative_admin', 403);
        $link = DB::transaction(function () use ($id, $access, $audit): string {
            $user = $this->localUsers()->where('active', true)->whereKeyNot(auth()->id())->lockForUpdate()->findOrFail($id);
            $audit->record('user.password_setup_issued', $user);

            return $access->setupLink($user);
        });
        session()->flash('success', 'Comparte el enlace de recuperación solo con el titular.');
        session()->flash('setup_link', $link);
    }

    public function changeStaffRole(int $id, AuditService $audit, AccountAccess $access): void
    {
        abort_unless(auth()->user()->role === 'cooperative_admin', 403);
        $role = $this->validate(["roleChanges.{$id}" => ['required', Rule::in(array_keys(self::STAFF_ROLES))]], [
            "roleChanges.{$id}.required" => 'Selecciona el nuevo rol.',
        ])['roleChanges'][$id];
        DB::transaction(function () use ($id, $role, $audit, $access): void {
            $user = $this->localUsers()->whereIn('role', array_keys(self::STAFF_ROLES))->whereKeyNot(auth()->id())->lockForUpdate()->findOrFail($id);
            if ($user->role !== $role) {
                $previous = $user->role;
                $user->update(['role' => $role]);
                Password::deleteToken($user);
                $access->invalidateSessions($user);
                $audit->record('user.role_changed', $user, ['before' => $previous, 'after' => $role]);
            }
        });
        unset($this->roleChanges[$id]);
        session()->flash('success', 'Se actualizó el rol del usuario.');
    }

    private function localUsers(): Builder
    {
        return User::where('cooperative_id', auth()->user()->cooperative_id);
    }

    public function render()
    {
        return view('livewire.users', [
            'users' => $this->localUsers()->orderBy('name')->get(),
            'memberships' => Membership::with('person')->where('status', 'active')->whereNotIn('person_id', $this->localUsers()->whereNotNull('person_id')->select('person_id'))->get(),
        ])->layout('components.layouts.app', ['title' => 'Usuarios']);
    }
}
