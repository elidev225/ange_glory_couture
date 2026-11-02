<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Mail\NewOrderMail;
use App\Mail\OrderPlacedMail;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\WhatsappClick;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_must_sign_in_before_ordering(): void
    {
        $product = Product::factory()->create();

        $this->get(route('orders.create', $product))->assertRedirect(route('account.login'));
    }

    public function test_signed_in_customer_places_an_order_and_both_sides_are_emailed(): void
    {
        Mail::fake();
        $customer = Customer::factory()->create(['name' => null]);
        $product = Product::factory()->create();

        $response = $this->actingAs($customer, 'customer')->post(route('orders.store', $product), [
            'name' => 'Marie Lavoie',
            'phone' => '+1 581 000 0000',
            'event_date' => now()->addMonths(3)->toDateString(),
            'message' => 'En ivoire, manches longues.',
        ]);

        $order = Order::query()->sole();
        $response->assertRedirect(route('account.orders.show', $order));

        $this->assertSame(OrderStatus::New, $order->status);
        $this->assertSame($product->id, $order->product_id);
        $this->assertSame('Marie Lavoie', $customer->fresh()->name);
        $this->assertCount(1, $order->statusChanges);
        Mail::assertSent(OrderPlacedMail::class, fn (OrderPlacedMail $mail): bool => $mail->hasTo($customer->email));
        Mail::assertSent(NewOrderMail::class);
    }

    public function test_customers_cannot_see_other_customers_orders(): void
    {
        $order = Order::factory()->create();

        $this->actingAs(Customer::factory()->create(), 'customer')
            ->get(route('account.orders.show', $order))
            ->assertNotFound();
    }

    public function test_whatsapp_button_records_the_click_and_opens_a_prefilled_conversation(): void
    {
        app(Settings::class)->put(['contact.whatsapp' => '+1 (581) 889-2520']);
        $order = Order::factory()->create();

        $response = $this->actingAs($order->customer, 'customer')
            ->get(route('whatsapp', ['order' => $order->reference, 'source' => 'order-confirmation']));

        $response->assertRedirect();
        $this->assertStringStartsWith('https://wa.me/15818892520?text=', $response->headers->get('Location'));
        $this->assertStringContainsString(rawurlencode($order->reference), $response->headers->get('Location'));
        $this->assertNotNull($order->fresh()->whatsapp_opened_at);
        $this->assertDatabaseHas(WhatsappClick::class, ['order_id' => $order->id, 'product_id' => $order->product_id, 'customer_id' => $order->customer_id]);
    }

    public function test_order_references_are_sequential_per_year(): void
    {
        $first = Order::factory()->create();
        $second = Order::factory()->create();

        $this->assertSame(sprintf('AGC-%d-0001', now()->year), $first->reference);
        $this->assertSame(sprintf('AGC-%d-0002', now()->year), $second->reference);
    }
}
