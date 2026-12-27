<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\PhonePasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class PhonePasswordResetController extends Controller
{
    public function store(Request $request, PhonePasswordReset $resets): RedirectResponse
    {
        $data = $request->validateWithBag('phoneReset', [
            'phone' => ['required', 'string', 'max:20'],
            'code' => ['required', 'digits:6'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ], [
            'phone.required' => 'Telefon raqamni kiriting.',
            'code.required' => 'Telegramdan kelgan kodni kiriting.',
            'code.digits' => 'Kod 6 ta raqamdan iborat bo‘lishi kerak.',
            'password.required' => 'Yangi parolni kiriting.',
            'password.min' => 'Parol kamida :min ta belgidan iborat bo‘lsin.',
            'password.confirmed' => 'Parollar bir-biriga mos kelmadi.',
        ]);

        if (! $resets->reset($data['phone'], $data['code'], $data['password'])) {
            throw ValidationException::withMessages([
                'code' => 'Kod noto‘g‘ri yoki muddati tugagan. Telegram botdan yangi kod oling.',
            ])->errorBag('phoneReset');
        }

        return redirect()->route('login')
            ->withInput(['email' => $data['phone']])
            ->with('status', 'Parolingiz yangilandi. Yangi parol bilan kiring.');
    }
}
