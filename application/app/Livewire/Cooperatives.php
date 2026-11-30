<?php

namespace App\Livewire;

use App\Models\Cooperative;
use App\Models\User;
use App\Services\AccountAccess;
use App\Services\AuditService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Component;

class Cooperatives extends Component
{
    public string $name = '';

    public string $adminName = '';

    public string $adminEmail = '';

    public function save(AccountAccess $access, AuditService $audit): void
    {
        abort_unless(auth()->user()->isPlatformAdmin(), 403);
        $data = $this->validate(['name' => ['required', 'string', 'max:150'], 'adminName' => ['required', 'string', 'max:120'], 'adminEmail' => ['required', 'email', 'unique:users,email']]);
        $link = DB::transaction(function () use ($data, $access, $audit): string {
            $cooperative = Cooperative::create(['name' => $data['name'], 'slug' => Str::slug($data['name']).'-'.Str::lower(Str::random(4)), 'status' => 'active']);
            $admin = User::create(['cooperative_id' => $cooperative->id, 'name' => $data['adminName'], 'email' => $data['adminEmail'], 'password' => Str::random(64), 'role' => 'cooperative_admin', 'active' => true]);
            $audit->record('cooperative.created', $cooperative);
            $audit->record('user.invited', $admin);

            return $access->setupLink($admin);
        });
        $this->reset();
        session()->flash('success', 'La cooperativa fue creada. Comparte el enlace de acceso solo con su administrador.');
        session()->flash('setup_link', $link);
    }

    public function render()
    {
        return view('livewire.cooperatives', ['cooperatives' => Cooperative::withCount(['users', 'memberships'])->latest()->get()])->layout('components.layouts.app', ['title' => 'Cooperativas']);
    }
}
