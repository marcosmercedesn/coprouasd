<!doctype html>
<html lang="es" data-theme="system">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Configurar contraseña · ORCODOM</title><link rel="stylesheet" href="{{ asset('app.css') }}"></head>
<body>
    <main class="login-panel">
        <div class="login-card">
            <h1>Configurar contraseña</h1>
            <p>Este enlace solo se puede usar una vez. Usa una contraseña de al menos 12 caracteres.</p>
            <form method="post" action="{{ route('password.setup.update', ['token' => $token, 'email' => $email]) }}" class="stack">
                @csrf
                <label>Correo electrónico<input name="email" type="email" value="{{ $email }}" readonly autocomplete="username"></label>
                <label>Nueva contraseña<input name="password" type="password" required minlength="12" maxlength="72" autocomplete="new-password"></label>
                <label>Confirmar contraseña<input name="password_confirmation" type="password" required minlength="12" maxlength="72" autocomplete="new-password"></label>
                @if($errors->any())
                    <ul class="notice form-errors" role="alert">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                @endif
                <button class="button primary full" type="submit">Guardar contraseña</button>
            </form>
        </div>
    </main>
</body>
</html>
