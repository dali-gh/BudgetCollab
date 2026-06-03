<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(): View
    {
        return view('profile.show', [
            'user' => auth()->user(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.auth()->id()],
        ]);

        auth()->user()->update($validated);

        return redirect()->route('profile.show')
            ->with('success', 'Profil mis a jour.');
    }

    public function updateAvatar(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,gif,bmp', 'max:8192'],
        ], [
            'avatar.required' => 'Veuillez choisir une photo depuis votre ordinateur.',
            'avatar.image' => 'Le fichier choisi doit être une image.',
            'avatar.mimes' => 'Formats acceptés : JPG, JPEG, PNG, WEBP, GIF ou BMP.',
            'avatar.max' => 'La photo ne doit pas dépasser 8 MB.',
        ]);

        $user = auth()->user();
        if ($user->avatar && str_starts_with($user->avatar, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $user->avatar));
        }

        $path = $validated['avatar']->store('avatars', 'public');

        auth()->user()->update([
            'avatar' => Storage::url($path),
        ]);

        return redirect()->route('profile.show')
            ->with('success', 'Photo de profil importée avec succès.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        auth()->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('profile.show')
            ->with('success', 'Mot de passe mis a jour.');
    }

    public function requestDeletion(): RedirectResponse
    {
        auth()->user()->update([
            'status' => 'pending',
            'deletion_requested_at' => now(),
        ]);
        Auth::logout();

        return redirect('/')->with('success', 'Demande de suppression de compte envoyee.');
    }
}
