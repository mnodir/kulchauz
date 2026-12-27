<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\CourierAccounts;
use Illuminate\Http\RedirectResponse;

class CourierSettlementController extends Controller
{
    public function store(User $courier, CourierAccounts $accounts): RedirectResponse
    {
        abort_unless((bool) $courier->is_courier, 404);

        $redirect = redirect()->to(route('dashboard').'#couriers');
        if (! $accounts->settle($courier)) {
            return $redirect->with('courier_error', 'Bu kuryerda hisob-kitob qilinmagan buyurtma yo‘q.');
        }

        return $redirect->with('courier_success', $courier->name.' bilan hisob-kitob yopildi.');
    }
}
