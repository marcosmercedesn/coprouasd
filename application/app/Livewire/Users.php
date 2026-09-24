<?php

namespace App\Livewire;

use App\Models\User;
use App\Services\AuditService;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class Users extends Component
{
    public string $name = '';

    public string $email = '';

    public string $role = 'cashier';

    public string $password = '';

    public function save(AuditService $audit): void
    {
        abort_unless(auth()->user()->role === 'cooperative_admin', 403);
        $data = $this->validate(['name' => ['required', 'string', 'max:120'], 'email' => ['required', 'email', 'unique:users,email'], 'role' => ['required', 'in:cooperative_admin,loan_officer,cashier,auditor'], 'password' => ['required', 'string', 'min:10']]);
        $user = User::create([...$data, 'cooperative_id' => auth()->user()->cooperative_id, 'password' => Hash::make($data['password']), 'active' => true]);
        $audit->record('user.created', $user, ['role' => $user->role]);
        $this->reset(['name', 'email', 'password']);
        session()->flash('success', 'El usuario fue creado en la cooperativa activa.');
    }

    public function toggle(int $id, AuditService $audit): void
    {
        abort_unless(auth()->user()->role === 'cooperative_admin', 403);
        $user = User::whereKeyNot(auth()->id())->findOrFail($id);
        $user->update(['active' => ! $user->active]);
        $audit->record('user.status_changed', $user, ['active' => $user->active]);
    }

    public function render()
    {
        return view('livewire.users', ['users' => User::where('cooperative_id', auth()->user()->cooperative_id)->orderBy('name')->get()])->layout('components.layouts.app', ['title' => 'Usuarios']);
    }
}
