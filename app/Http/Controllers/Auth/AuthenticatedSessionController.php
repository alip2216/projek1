<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request)
    {
        // ⛔ WAJIB: hapus intended URL SEBELUM login
        $request->session()->remove('url.intended');

        // Proses autentikasi
        $request->authenticate();
        $request->session()->regenerate();

        $user = auth()->user();

        // Redirect berdasarkan role
        if ($user->role === 'admin') {
            return response()->json([
                'redirect' => route('admin.dashboard')
            ]);
        }
        return response()->json([
            'redirect' => route('dashboard')
        ]);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
