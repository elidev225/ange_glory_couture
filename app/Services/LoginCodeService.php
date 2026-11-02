<?php

namespace App\Services;

use App\Mail\LoginCodeMail;
use App\Models\Customer;
use App\Models\LoginCode;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

/**
 * Passwordless sign-in for customers: a short numeric code is emailed and checked once.
 */
class LoginCodeService
{
    public function send(string $email): void
    {
        $email = Str::lower(trim($email));
        $length = config('auth.login_codes.length');
        $code = str_pad((string) random_int(0, (10 ** $length) - 1), $length, '0', STR_PAD_LEFT);

        LoginCode::query()->where('email', $email)->whereNull('consumed_at')->delete();

        LoginCode::query()->create([
            'email' => $email,
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes(config('auth.login_codes.expire_minutes')),
        ]);

        Mail::to($email)->locale(app()->getLocale())->send(new LoginCodeMail($code));
    }

    /**
     * Check the code and return the matching customer (created on first sign-in), or null.
     */
    public function verify(string $email, string $code): ?Customer
    {
        $email = Str::lower(trim($email));

        $loginCode = LoginCode::query()
            ->where('email', $email)
            ->whereNull('consumed_at')
            ->latest('id')
            ->first();

        if (! $loginCode?->isUsable()) {
            return null;
        }

        if (! Hash::check(preg_replace('/\D+/', '', $code), $loginCode->code_hash)) {
            $loginCode->increment('attempts');

            return null;
        }

        $loginCode->update(['consumed_at' => now()]);

        $customer = Customer::query()->firstOrCreate(['email' => $email], ['locale' => app()->getLocale()]);
        $customer->forceFill([
            'email_verified_at' => $customer->email_verified_at ?? now(),
            'last_login_at' => now(),
        ])->save();

        return $customer;
    }
}
