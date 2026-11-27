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
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20', 'unique:users,phone'],
            'email' => ['nullable', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $email = trim((string) $request->input('email', ''));
        if ($email === '') {
            $digits = preg_replace('/\D+/', '', (string) $request->phone) ?: (string) time();
            $email = 'u' . $digits . '@kulcha.local';
            $suffix = 1;
            while (User::where('email', $email)->exists()) {
                $email = 'u' . $digits . '_' . $suffix++ . '@kulcha.local';
            }
        }

        $user = User::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        if ($request->boolean('checkout')) {
            $returnTo = (string) $request->input('return_to', route('home'));
            $path = parse_url($returnTo, PHP_URL_PATH) ?: '/';
            return redirect()->to($path . '?open_checkout=1');
        }

        return redirect()->route('home');
    }
}
