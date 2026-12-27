<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->timestamp('scheduled_at')->nullable()->index();
        });

        Schema::table('products', function (Blueprint $table) {
            $table->unsignedInteger('sort_order')->default(0)->index();
        });

        DB::table('orders')
            ->where('note', 'like', '[Oldindan buyurtma:%')
            ->orderBy('id')
            ->each(function (object $order): void {
                if (! preg_match('/^\[Oldindan buyurtma: (\d{2}\.\d{2}\.\d{4}) · (\d{2}:\d{2})\]\s*(.*)$/su', (string) $order->note, $match)) {
                    return;
                }

                $scheduledAt = Carbon::createFromFormat('d.m.Y H:i', $match[1].' '.$match[2], config('app.timezone'));
                DB::table('orders')->where('id', $order->id)->update([
                    'scheduled_at' => $scheduledAt->startOfMinute()->toDateTimeString(),
                    'note' => $match[3] !== '' ? $match[3] : null,
                ]);
            });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['scheduled_at']);
            $table->dropColumn('scheduled_at');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['sort_order']);
            $table->dropColumn('sort_order');
        });
    }
};
