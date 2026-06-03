<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SocialAuthController extends Controller
{
    public function google(): RedirectResponse
    {
        $user = User::firstOrCreate(
            ['email' => 'google.demo@budgetcollab.com'],
            [
                'name' => 'Google Demo User',
                'password' => Hash::make('password'),
                'role' => 'user',
                'status' => 'active',
                'avatar' => 'https://api.dicebear.com/7.x/avataaars/svg?seed=Google',
                'email_verified_at' => now(),
            ]
        );

        $user->update([
            'status' => 'active',
            'deletion_requested_at' => null,
        ]);

        Auth::login($user);

        return redirect()->route('dashboard')
            ->with('success', 'Connecté avec Google en mode démo local.');
    }

    public function passkey(): RedirectResponse
    {
        $user = User::firstOrCreate(
            ['email' => 'passkey.demo@budgetcollab.com'],
            [
                'name' => 'Passkey Demo User',
                'password' => Hash::make('password'),
                'role' => 'user',
                'status' => 'active',
                'avatar' => 'https://api.dicebear.com/7.x/avataaars/svg?seed=Passkey',
                'email_verified_at' => now(),
            ]
        );

        $user->update([
            'status' => 'active',
            'deletion_requested_at' => null,
        ]);

        Auth::login($user);

        return redirect()->route('dashboard')
            ->with('success', 'Connecté avec Passkey en mode démo local.');
    }
}
