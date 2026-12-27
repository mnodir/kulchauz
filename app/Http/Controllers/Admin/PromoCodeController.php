<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PromoCode;
use App\Services\OrderDiscounts;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PromoCodeController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $request->merge(['code' => PromoCode::normalize((string) $request->input('code'))]);

        $data = $request->validateWithBag('promoCode', [
            'code' => ['required', 'string', 'min:3', 'max:32', 'regex:/^[A-Z0-9_-]+$/', 'unique:promo_codes,code'],
            'type' => ['required', 'in:percent,fixed'],
            'value' => ['required', 'integer', 'min:1', $request->input('type') === 'percent' ? 'max:100' : 'max:10000000'],
            'min_order' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'usage_limit' => ['nullable', 'integer', 'min:1', 'max:1000000'],
            'expires_on' => ['nullable', 'date', 'after_or_equal:today'],
            'once_per_user' => ['nullable', 'boolean'],
        ], [
            'code.required' => 'Promokod nomini kiriting.',
            'code.min' => 'Promokod kamida 3 ta belgidan iborat bo‘lsin.',
            'code.regex' => 'Promokodda faqat lotin harflari, raqamlar, - va _ bo‘lishi mumkin.',
            'code.unique' => 'Bunday promokod allaqachon bor.',
            'value.required' => 'Chegirma miqdorini kiriting.',
            'value.max' => 'Chegirma miqdori juda katta.',
            'expires_on.after_or_equal' => 'Tugash sanasi o‘tgan kun bo‘lmasin.',
        ]);

        PromoCode::query()->create([
            ...$data,
            'min_order' => (int) ($data['min_order'] ?? 0),
            'once_per_user' => $request->boolean('once_per_user'),
            'is_active' => true,
        ]);

        return $this->back('Promokod yaratildi.');
    }

    public function toggle(PromoCode $promoCode): RedirectResponse
    {
        $promoCode->update(['is_active' => ! $promoCode->is_active]);

        return $this->back($promoCode->is_active ? 'Promokod yoqildi.' : 'Promokod o‘chirib qo‘yildi.');
    }

    public function destroy(PromoCode $promoCode): RedirectResponse
    {
        $promoCode->delete();

        return $this->back('Promokod o‘chirildi.');
    }

    public function saveLoyalty(Request $request, OrderDiscounts $discounts): RedirectResponse
    {
        $data = $request->validateWithBag('promoCode', [
            'earn_percent' => ['required', 'integer', 'min:0', 'max:50'],
            'max_spend_percent' => ['required', 'integer', 'min:0', 'max:100'],
        ], [
            'earn_percent.max' => 'Bonus foizi 50% dan oshmasin.',
            'max_spend_percent.max' => 'Ishlatish chegarasi 100% dan oshmasin.',
        ]);

        $discounts->saveLoyaltySettings((int) $data['earn_percent'], (int) $data['max_spend_percent']);

        return $this->back('Bonus sozlamalari saqlandi.');
    }

    private function back(string $message): RedirectResponse
    {
        return redirect()->to(route('dashboard').'#rewards')->with('rewards_success', $message);
    }
}
