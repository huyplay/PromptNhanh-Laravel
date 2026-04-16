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
        abort_unless(in_array($provider, ['google', 'facebook'], true), 404);

        return Socialite::driver($provider)->redirect();
    }

    public function callback(string $provider): RedirectResponse
    {
        abort_unless(in_array($provider, ['google', 'facebook'], true), 404);

        $socialUser = Socialite::driver($provider)->user();
        $email = $socialUser->getEmail() ?: $this->fallbackEmail($provider, $socialUser->getId());

        $user = User::query()
            ->where(function ($query) use ($provider, $socialUser) {
                $query->where('provider', $provider)
                    ->where('provider_id', $socialUser->getId());
            })
            ->orWhere('email', $email)
            ->first();

        if (! $user) {
            $user = User::create([
                'name' => $socialUser->getName() ?: $socialUser->getNickname() ?: 'User',
                'username' => $this->uniqueUsername($socialUser->getNickname() ?: $socialUser->getName()),
                'email' => $email,
                'email_verified_at' => now(),
                'password' => Hash::make(Str::password()),
                'avatar' => $socialUser->getAvatar(),
                'provider' => $provider,
                'provider_id' => $socialUser->getId(),
                'role' => 'user',
            ]);
        } else {
            $user->fill([
                'provider' => $provider,
                'provider_id' => $socialUser->getId(),
                'avatar' => $user->avatar ?: $socialUser->getAvatar(),
            ])->save();
        }

        Auth::login($user, true);

        return redirect()->intended(route('dashboard', absolute: false));
    }

    private function uniqueUsername(?string $baseName): string
    {
        $base = Str::slug($baseName ?: 'user', '_');
        $base = $base !== '' ? $base : 'user';
        $candidate = $base;
        $i = 1;

        while (User::where('username', $candidate)->exists()) {
            $i++;
            $candidate = $base . '_' . $i;
        }

        return $candidate;
    }

    private function fallbackEmail(string $provider, string $providerId): string
    {
        return sprintf('%s_%s@social.promptnhanh.local', $provider, $providerId);
    }
}
