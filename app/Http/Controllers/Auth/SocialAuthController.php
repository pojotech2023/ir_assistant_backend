<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    public function redirect(string $provider): RedirectResponse
    {
        $this->ensureProviderSupported($provider);

        return Socialite::driver($provider)->redirect();
    }

    public function callback(string $provider): RedirectResponse
    {
        $this->ensureProviderSupported($provider);

        $socialUser = Socialite::driver($provider)->stateless()->user();
        $providerIdColumn = $provider === 'google' ? 'google_id' : 'microsoft_id';

        $user = User::where($providerIdColumn, $socialUser->getId())
            ->orWhere('email', $socialUser->getEmail())
            ->first();

        if (! $user) {
            $user = User::forceCreate([
                'name' => $socialUser->getName() ?: $socialUser->getNickname() ?: 'IR Assist User',
                'email' => $socialUser->getEmail(),
                'password' => Hash::make(Str::random(32)),
                'email_verified_at' => now(),
                $providerIdColumn => $socialUser->getId(),
            ]);
        } else {
            $user->forceFill([
                $providerIdColumn => $socialUser->getId(),
                'email_verified_at' => $user->email_verified_at ?? now(),
            ])->save();
        }

        Auth::login($user, true);

        return redirect()->intended(route('ir-assist.dashboard'));
    }

    private function ensureProviderSupported(string $provider): void
    {
        abort_unless(in_array($provider, ['google', 'microsoft'], true), 404);
    }
}
