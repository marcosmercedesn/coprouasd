<?php

namespace App\Livewire;

use App\Models\Cooperative;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Livewire\Component;

class Cooperatives extends Component
{
    public string $name = '';

    public string $adminName = '';

    public string $adminEmail = '';

    public function save(): void
    {
        abort_unless(auth()->user()->isPlatformAdmin(), 403);
        $data = $this->validate(['name' => ['required', 'string', 'max:150'], 'adminName' => ['required', 'string', 'max:120'], 'adminEmail' => ['required', 'email', 'unique:users,email']]);
        $cooperative = Cooperative::create(['name' => $data['name'], 'slug' => Str::slug($data['name']).'-'.Str::lower(Str::random(4)), 'status' => 'active']);
        User::create(['cooperative_id' => $cooperative->id, 'name' => $data['adminName'], 'email' => $data['adminEmail'], 'password' => Hash::make('Orcodom2026!'), 'role' => 'cooperative_admin', 'active' => true]);
        $this->reset();
        session()->flash('success', 'La cooperativa y su administrador fueron creados.');
    }

    public function render()
    {
        return view('livewire.cooperatives', ['cooperatives' => Cooperative::withCount(['users', 'memberships'])->latest()->get()])->layout('components.layouts.app', ['title' => 'Cooperativas']);
    }
}
