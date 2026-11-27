<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminCourierController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
        ]);

        do {
            $email = 'courier' . Str::lower(Str::random(10)) . '@gmail.com';
        } while (User::where('email', $email)->exists());

        $password = Str::random(14);

        $courier = User::create([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $email,
            'password' => $password,
            'is_admin' => false,
            'is_courier' => true,
        ]);

        return back()->with('courier_credentials', [
            'name' => $courier->name,
            'email' => $email,
            'password' => $password,
        ]);
    }

    /** Admin kuryerni o‘chiradi. Kuryerning zakazlari saqlanadi. */
    public function destroy(User $courier)
    {
        $redirect = redirect()->to(route('dashboard') . '#couriers');

        // Faqat kuryer o‘chiriladi: admin yoki oddiy mijoz emas.
        if (! $courier->is_courier || $courier->is_admin) {
            return $redirect->with('courier_error', 'Tanlangan foydalanuvchi kuryer emas, o‘chirib bo‘lmaydi.');
        }

        if ($courier->id === auth()->id()) {
            return $redirect->with('courier_error', 'O‘z hisobingizni o‘chira olmaysiz.');
        }

        $name = $courier->name;

        DB::transaction(function () use ($courier) {
            // Avval zakazlardan kuryerni ajratamiz, keyin akkauntni o‘chiramiz.
            $courier->courierOrders()->update(['courier_id' => null]);
            $courier->delete();
        });

        return $redirect->with('courier_success', "Kuryer “{$name}” o‘chirildi. Uning zakazlari saqlab qolindi.");
    }
}