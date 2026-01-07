<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(Request $request): RedirectResponse
    {
        // VALIDASI INPUT REGISTER
        $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'unique:'.User::class,
            ],

            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults(),
            ],

            // Opsional, jika kamu ingin langsung input gender & age saat register
            'gender' => ['nullable', 'in:male,female'],
            'age'    => ['nullable', 'integer', 'min:10', 'max:120'],
        ]);

        // CREATE USER
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'user',
            'gender'   => $request->gender ?? null,
            'age'      => $request->age ?? null,
        ]);

        // EVENT UNTUK EMAIL VERIFICATION BREEZE (Jika fitur aktif)
        event(new Registered($user));

        // REDIRECT KE LOGIN
        return redirect()->route('login')->with('success', 'Your account has been successfuly created! Please login.');
    }
}
