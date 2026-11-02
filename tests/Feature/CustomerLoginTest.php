<?php

namespace Tests\Feature;

use App\Mail\LoginCodeMail;
use App\Models\Customer;
use App\Models\LoginCode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CustomerLoginTest extends TestCase
{
    use RefreshDatabase;

    private function requestCode(string $email): string
    {
        Mail::fake();

        $this->post(route('account.login.send'), ['email' => $email])->assertRedirect(route('account.verify'));

        $code = null;
        Mail::assertSent(LoginCodeMail::class, function (LoginCodeMail $mail) use ($email, &$code): bool {
            $code = $mail->code;

            return $mail->hasTo($email);
        });

        return $code;
    }

    public function test_customer_signs_in_with_the_emailed_code_and_an_account_is_created(): void
    {
        $code = $this->requestCode('cliente@example.com');

        $this->post(route('account.verify.store'), ['code' => $code])->assertRedirect(route('account.index'));

        $this->assertAuthenticatedAs(Customer::query()->where('email', 'cliente@example.com')->firstOrFail(), 'customer');
    }

    public function test_a_wrong_code_is_rejected_and_counted(): void
    {
        $code = $this->requestCode('cliente@example.com');
        $wrongCode = $code === '000000' ? '111111' : '000000';

        $this->post(route('account.verify.store'), ['code' => $wrongCode])->assertSessionHasErrors('code');

        $this->assertGuest('customer');
        $this->assertSame(1, LoginCode::query()->first()->attempts);
    }

    public function test_an_expired_code_is_rejected(): void
    {
        $code = $this->requestCode('cliente@example.com');
        $this->travel(config('auth.login_codes.expire_minutes') + 1)->minutes();

        $this->post(route('account.verify.store'), ['code' => $code])->assertSessionHasErrors('code');

        $this->assertGuest('customer');
    }

    public function test_a_code_cannot_be_used_twice(): void
    {
        $code = $this->requestCode('cliente@example.com');
        $this->post(route('account.verify.store'), ['code' => $code]);
        $this->post(route('account.logout'));

        $this->withSession(['login_email' => 'cliente@example.com'])
            ->post(route('account.verify.store'), ['code' => $code])
            ->assertSessionHasErrors('code');
    }
}
