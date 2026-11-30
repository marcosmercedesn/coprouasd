<!doctype html>
<html lang="es" data-theme="system">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}"><title>Acceso · ORCODOM</title><link rel="stylesheet" href="{{ asset('app.css') }}"><script src="{{ asset('app.js') }}" defer></script></head>
<body class="login-page">
    <main class="login-shell">
        <section class="login-context">
            <a class="brand brand-login" href="/"><span class="brand-mark">O</span><span><strong>ORCODOM</strong><small>Organizador de Cooperativas Dominicanas</small></span></a>
            <div><span class="eyebrow">Operación financiera con claridad</span><h1>Todo lo importante, en el lugar correcto.</h1><p>Socios, ahorros, crédito y decisiones explicables en una experiencia diseñada para trabajar con confianza.</p></div>
            <div class="login-stats"><span><strong>2</strong> cooperativas de prueba</span><span><strong>100%</strong> datos ficticios</span><span><strong>24/7</strong> trazabilidad</span></div>
        </section>
        <section class="login-panel">
            <div class="login-card">
                <span class="eyebrow">Acceso seguro</span><h2>Bienvenido de nuevo</h2><p>Ingresa con las credenciales asignadas a tu rol.</p>
                @if(session('success'))<p class="notice success" role="status">{{ session('success') }}</p>@endif
                <form method="POST" action="{{ route('login.store') }}" class="stack">@csrf
                    <label>Correo electrónico<input name="email" type="email" value="{{ old('email', app()->isLocal() ? 'admin@horizonte.test' : '') }}" required autofocus autocomplete="email"></label>
                    <label>Contraseña<input name="password" type="password" required autocomplete="current-password"></label>
                    @error('email')<span class="field-error">{{ $message }}</span>@enderror
                    <label class="check"><input name="remember" type="checkbox"><span>Recordar este dispositivo</span></label>
                    <button class="button primary full" type="submit">Iniciar sesión</button>
                </form>
                <p class="demo-note">Si olvidaste tu contraseña, solicita un enlace de acceso a la administración de tu cooperativa.</p>
            </div>
        </section>
    </main>
</body></html>