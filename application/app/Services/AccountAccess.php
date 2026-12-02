<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class AccountAccess
{
    public function setupLink(User $user): string
    {
        return route('password.setup', ['token' => Password::createToken($user), 'email' => $user->email]);
    }

    public function revoke(User $user): void
    {
        $user->update(['active' => false]);
        Password::deleteToken($user);
        $this->invalidateSessions($user);
    }

    public function invalidateSessions(User $user): void
    {
        $user->forceFill(['remember_token' => Str::random(60)])->save();
        if (config('session.driver') === 'database') {
            DB::connection(config('session.connection'))->table(config('session.table'))
                ->where('user_id', $user->id)->delete();
        }
    }
}
