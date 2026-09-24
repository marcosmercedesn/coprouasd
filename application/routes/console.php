<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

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
