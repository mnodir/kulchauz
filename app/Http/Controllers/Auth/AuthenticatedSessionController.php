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
     * Login sahifasi.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Foydalanuvchini tizimga kiritish.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();

        // Admin dashboard
        if ($user->is_admin) {
            return redirect()->route('dashboard');
        }

        // Kuryer dashboard
        if ($user->is_courier) {
            return redirect()->route('courier.dashboard');
        }

        // Oddiy mijoz
        if ($request->boolean('checkout')) {
            $returnTo = (string) $request->input('return_to', route('home'));
            $path = parse_url($returnTo, PHP_URL_PATH) ?: '/';
            return redirect()->to($path . '?open_checkout=1');
        }

        return redirect()->route('home');
    }

    /**
     * Tizimdan chiqish.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/')->withHeaders([
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
        ]);
    }
}
