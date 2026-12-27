<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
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
        if (is_string($request->input('email'))) {
            $request->merge(['email' => Str::lower(trim($request->input('email')))]);
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'password.min' => 'Parol kamida :min ta belgidan iborat bo‘lsin.',
            'password.confirmed' => 'Parollar bir-biriga mos kelmadi.',
        ]);

        $digits = User::phoneKey($request->input('phone'));
        if (strlen($digits) < 12) {
            throw ValidationException::withMessages(['phone' => 'Telefon raqamni to‘liq kiriting.']);
        }

        $email = (string) $request->input('email', '');
        $hasPhoneAccount = User::withPhone($digits)->contains(fn (User $user): bool => ! $user->is_courier);
        $hasEmailAccount = $email !== '' && User::query()->whereRaw('LOWER(email) = ?', [$email])->exists();

        if ($hasPhoneAccount || $hasEmailAccount) {
            $checkout = $request->boolean('checkout')
                ? ['checkout' => 1, 'return_to' => $request->input('return_to', route('home'))]
                : [];

            return redirect()
                ->route('login', $checkout)
                ->withInput(['email' => $hasPhoneAccount ? $request->input('phone') : $email])
                ->with('status', 'Bu hisob allaqachon ro‘yxatdan o‘tgan. Avval qo‘ygan parolingiz bilan kiring.');
        }

        $phone = $digits;
        if (strlen($digits) === 12 && str_starts_with($digits, '998')) {
            $phone = sprintf('+998 %s %s %s %s', substr($digits, 3, 2), substr($digits, 5, 3), substr($digits, 8, 2), substr($digits, 10, 2));
        }
        if (User::query()->where('phone', $phone)->exists()) {
            $phone = '+'.$digits;
        }

        if ($email === '') {
            $email = 'u'.$digits.'@kulcha.local';
            $suffix = 1;
            while (User::where('email', $email)->exists()) {
                $email = 'u'.$digits.'_'.$suffix++.'@kulcha.local';
            }
        }

        $user = User::create([
            'name' => $request->name,
            'phone' => $phone,
            'email' => $email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user, true);
        $request->session()->regenerate();

        if ($request->boolean('checkout')) {
            $returnTo = (string) $request->input('return_to', route('home'));
            $path = parse_url($returnTo, PHP_URL_PATH) ?: '/';

            return redirect()->to($path.'?open_checkout=1');
        }

        return redirect()->route('home');
    }
}
