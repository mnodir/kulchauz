<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourierAuthController extends Controller
{
    /**
     * Kuryer login sahifasi.
     */
    public function create()
    {
        return view('courier.login');
    }

    /**
     * Kuryerni tizimga kiritish.
     */
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $login = trim($credentials['login']);
        $digits = preg_replace('/\D+/', '', $login);
        $user = null;

        if (str_contains($login, '@')) {
            $user = \App\Models\User::where('email', $login)->where('is_courier', 1)->first();
        } elseif ($digits !== '') {
            $user = \App\Models\User::where('is_courier', 1)
                ->get()
                ->first(fn ($u) => preg_replace('/\D+/', '', (string) $u->phone) === $digits);
        }

        if (!$user || !Auth::attempt([
            'email' => $user->email,
            'password' => $credentials['password'],
            'is_courier' => 1,
        ])) {
            return back()
                ->withErrors([
                    'login' => 'Login yoki parol noto‘g‘ri.',
                ])
                ->onlyInput('login');
        }

        $request->session()->regenerate();

        return redirect()->route('courier.dashboard');
    }

    /**
     * Kuryerni tizimdan chiqarish.
     */
    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
