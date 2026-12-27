<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\PhonePasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function resetPassword(Request $request, PhonePasswordReset $resets): RedirectResponse
    {
        $data = $request->validateWithBag('userReset', [
            'user_id' => ['nullable', 'integer', 'required_without:phone'],
            'phone' => ['nullable', 'string', 'max:20', 'required_without:user_id'],
        ], [
            'phone.required_without' => 'Mijozning telefon raqamini kiriting.',
        ]);

        $user = isset($data['user_id'])
            ? User::query()->where('is_admin', false)->where('is_courier', false)->find($data['user_id'])
            : $resets->findCustomer($data['phone'] ?? null);

        $back = redirect()->to(route('dashboard').'#users');

        if (! $user) {
            return $back->with('user_reset_error', 'Bu raqam bilan mijoz topilmadi.');
        }

        $password = Str::password(8, symbols: false);
        $resets->setPassword($user, $password);

        return $back->with('user_reset', [
            'name' => $user->name,
            'login' => $user->phone ?: $user->email,
            'password' => $password,
        ]);
    }

    public function destroy(User $user)
    {
        // O'z hisobini o'chirishga ruxsat yo'q
        if (auth()->id() === $user->id) {
            return back()->with(
                'error',
                'O‘z hisobingizni o‘chira olmaysiz!'
            );
        }

        // Foydalanuvchini o'chirish
        $user->delete();

        return redirect()->route('dashboard')
            ->with('success', 'Foydalanuvchi muvaffaqiyatli o‘chirildi!');
    }
}
