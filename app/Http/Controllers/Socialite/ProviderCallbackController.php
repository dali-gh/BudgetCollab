<?php

namespace App\Http\Controllers\Socialite;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Str;

class ProviderCallbackController extends Controller
{
    public function __invoke(string $provider)
    {
        if (!in_array($provider, ['google', 'github'])) {
            return redirect()->route('login')
                ->withErrors(['provider' => 'Invalid provider']);
        }

        // [FIX] stateless() to avoid InvalidStateException
        try {
            $socialUser = Socialite::driver($provider)->stateless()->user();
        } catch (\Exception $e) {
            return redirect()->route('login')
                ->withErrors(['email' => 'OAuth authentication failed, please try again.']);
        }

        $user = User::where('email', $socialUser->getEmail())->first();

        if (!$user) {
            $user = User::create([
                'name'              => $socialUser->getName() ?? $socialUser->getNickname() ?? 'User',
                'email'             => $socialUser->getEmail(),
                // [FIX] password column is NOT NULL in SQLite — cannot insert null
                // solution: generate a random hashed password (user will never use it, they login via OAuth)
                'password'          => Hash::make(Str::random(32)),
                'role'              => 'user',
                'status'            => 'active',
                'avatar'            => $socialUser->getAvatar()
                                        ?? 'https://api.dicebear.com/7.x/avataaars/svg?seed=' . urlencode($socialUser->getName()),
                'email_verified_at' => now(),
            ]);
        }

        // respect admin approval system for existing users
        if ($user->status !== 'active') {
            return redirect()->route('login')
                ->withErrors(['email' => 'Account not approved by admin']);
        }

        Auth::login($user);

        return redirect()->route('dashboard');
    }
}