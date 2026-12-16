<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration page.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle a new user registration.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'confirmed',
            ],

            'in_game_name' => [
                'required_if:userType,user',
                'nullable',
                'string',
                'max:255',
            ],

            'player_uid' => [
                'required_if:userType,user',
                'nullable',
                'string',
                'max: 20',
                'unique:users,player_uid',
            ],

            'phone' => [
                'required',
                'string',
                'max:15',
            ],

            'avatar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        // Upload avatar
        $avatarPath = null;

        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')
                ? $request->file('avatar')->store('avatars', 'public')
                : null;
        }

        // Create user account
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'in_game_name' => $validated['in_game_name'],
            'player_uid' => $validated['player_uid'],
            'phone' => $validated['phone'],
            'avatar' => $avatarPath,
        ]);

        // Dispatch registered event
        event(new Registered($user));

        // Login user
        Auth::login($user);

        // Regenerate session
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }
}
