<?php

use App\Http\Controllers\OrderController;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Schedule::command('kulcha:backup --if-stale')
    ->dailyAt('03:15')
    ->timezone('Asia/Tashkent');

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('telegram:bot', function () {
    $this->info('Kulcha Telegram bot ishga tushdi (to‘xtatish: Ctrl+C)...');
    $controller = app(OrderController::class);
    while (true) {
        try {
            $n = $controller->processPendingTelegramUpdates();
            if ($n > 0) {
                $this->line(now()->format('H:i:s')." — {$n} ta xabarga javob yuborildi.");
            }
        } catch (Throwable $e) {
            $this->error($e->getMessage());
        }
        sleep(2);
    }
})->purpose('Telegram botni lokalda doimiy tinglash');
