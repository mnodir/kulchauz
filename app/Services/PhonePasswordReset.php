<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PhonePasswordReset
{
    public const LIFETIME_MINUTES = 10;

    private const MAX_ATTEMPTS = 5;

    public function findCustomer(?string $phone): ?User
    {
        if (strlen(User::phoneKey($phone)) !== 12) {
            return null;
        }

        return User::withPhone($phone)->first(fn (User $user): bool => ! $user->is_admin && ! $user->is_courier);
    }

    public function issueCode(User $user): string
    {
        $code = (string) random_int(100000, 999999);

        DB::table('password_reset_codes')->updateOrInsert(
            ['user_id' => $user->id],
            [
                'code_hash' => Hash::make($code),
                'attempts' => 0,
                'expires_at' => now()->addMinutes(self::LIFETIME_MINUTES),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        return $code;
    }

    public function reset(string $phone, string $code, string $password): bool
    {
        $user = $this->findCustomer($phone);
        if (! $user) {
            return false;
        }

        return DB::transaction(function () use ($user, $code, $password): bool {
            $query = DB::table('password_reset_codes')->where('user_id', $user->id);
            $record = (clone $query)->lockForUpdate()->first();

            if (! $record || now()->gt($record->expires_at) || $record->attempts >= self::MAX_ATTEMPTS) {
                $query->delete();

                return false;
            }

            if (! Hash::check($code, $record->code_hash)) {
                $query->increment('attempts');

                return false;
            }

            $query->delete();
            $this->setPassword($user, $password);

            return true;
        });
    }

    public function setPassword(User $user, string $password): void
    {
        $user->forceFill([
            'password' => $password,
            'remember_token' => Str::random(60),
        ])->save();
    }
}
