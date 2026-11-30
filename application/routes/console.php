<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('orcodom:seed-if-empty', function () {
    if (User::query()->exists()) {
        $this->info('La base ya contiene usuarios; no se duplicaron datos ficticios.');

        return;
    }

    Artisan::call('db:seed', ['--force' => true]);
    $this->info('Datos ficticios cargados.');
})->purpose('Carga los datos ficticios únicamente en una base vacía');

Artisan::command('orcodom:create-platform-admin {email} {--name=}', function () {
    $validator = Validator::make([
        'email' => $this->argument('email'),
        'name' => $this->option('name') ?? 'Administración ORCODOM',
    ], [
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'name' => ['required', 'string', 'max:255'],
    ]);

    if ($validator->fails()) {
        $this->error($validator->errors()->first());

        return 1;
    }

    $password = Str::random(48);
    User::create([
        ...$validator->validated(),
        'password' => $password,
        'role' => 'platform_admin',
        'active' => true,
    ]);

    $this->line($password);

    return 0;
})->purpose('Crea un administrador de plataforma e imprime su contraseña inicial');
