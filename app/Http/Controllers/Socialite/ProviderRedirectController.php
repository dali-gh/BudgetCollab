<?php

namespace App\Http\Controllers\Socialite;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;

class ProviderRedirectController extends Controller
{
    public function __invoke(string $provider)
    {
        if (!in_array($provider, ['github', 'google'])) {
            return redirect(route('login'))
                ->withErrors(['provider' => 'Invalid provider']);
        }

        // [FIX] added stateless() to match the callback controller
        // both redirect and callback must use stateless() together
        try {
            return Socialite::driver($provider)->stateless()->redirect();
        } catch (\Exception $e) {
            return redirect(route('login'))
                ->withErrors(['provider' => 'Invalid provider']);
        }
    }
}