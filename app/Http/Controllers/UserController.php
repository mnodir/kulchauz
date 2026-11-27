<?php

namespace App\Http\Controllers;

use App\Models\User;

class UserController extends Controller
{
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
