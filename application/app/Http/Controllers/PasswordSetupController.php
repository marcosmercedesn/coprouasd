<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AccountAccess;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;

class PasswordSetupController extends Controller
{
    public function show(Request $request, string $token): Response
    {
        $email = $request->query('email');
        abort_unless(is_string($email), 404);

        return response()->view('auth.password-setup', compact('email', 'token'))
            ->header('Referrer-Policy', 'no-referrer')->header('Cache-Control', 'no-store');
    }

    public function update(Request $request, string $token, AccountAccess $access, AuditService $audit): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:12', 'max:72', 'confirmed'],
        ], [
            'password.min' => 'La contraseña debe tener al menos 12 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        DB::transaction(function () use ($data, $token, $access, $audit): void {
            $user = User::where('email', $data['email'])->where('active', true)->lockForUpdate()->first();
            if (! $user || ! Password::tokenExists($user, $token)) {
                throw ValidationException::withMessages(['email' => 'El enlace no es válido, venció o ya fue utilizado. Solicita uno nuevo.']);
            }

            $user->update(['password' => $data['password']]);
            Password::deleteToken($user);
            $access->invalidateSessions($user);
            $audit->record('user.password_set', $user);
        });

        return to_route('login')->with('success', 'Tu contraseña fue configurada. Ya puedes iniciar sesión.');
    }
}
