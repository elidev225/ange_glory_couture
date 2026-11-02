<?php

namespace Tests\Feature\Admin;

use App\Enums\OrderStatus;
use App\Mail\OrderStatusUpdatedMail;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class OrderManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_changing_the_status_records_history_and_notifies_the_customer(): void
    {
        Mail::fake();
        $order = Order::factory()->create();
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('admin.orders.update', $order), [
            'status' => OrderStatus::Fitting->value,
            'note' => 'Premier essayage le 12 mars.',
            'notify' => '1',
        ])->assertRedirect();

        $this->assertSame(OrderStatus::Fitting, $order->fresh()->status);
        $this->assertDatabaseHas('order_status_changes', [
            'order_id' => $order->id,
            'user_id' => $user->id,
            'to_status' => 'fitting',
            'customer_notified' => true,
        ]);
        Mail::assertSent(OrderStatusUpdatedMail::class, fn (OrderStatusUpdatedMail $mail): bool => $mail->hasTo($order->customer->email) && $mail->note === 'Premier essayage le 12 mars.');
    }

    public function test_customer_is_not_emailed_when_notification_is_unchecked(): void
    {
        Mail::fake();
        $order = Order::factory()->create();

        $this->actingAs(User::factory()->create())->put(route('admin.orders.update', $order), [
            'status' => OrderStatus::InProgress->value,
            'notify' => '0',
        ]);

        Mail::assertNotSent(OrderStatusUpdatedMail::class);
    }
}
