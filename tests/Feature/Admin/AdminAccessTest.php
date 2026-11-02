<?php

namespace Tests\Feature\Admin;

use App\Models\ContactMessage;
use App\Models\CustomRequest;
use App\Models\Order;
use App\Models\Post;
use App\Models\ProductCollection;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_sent_to_the_admin_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_signs_in_with_email_and_password(): void
    {
        $user = User::factory()->admin()->create();

        $this->post(route('admin.login.store'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_deactivated_accounts_cannot_sign_in(): void
    {
        $user = User::factory()->create(['is_active' => false]);

        $this->post(route('admin.login.store'), ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_editors_cannot_manage_settings_or_users(): void
    {
        $editor = User::factory()->create();

        $this->actingAs($editor)->get(route('admin.settings.edit'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($editor)->post(route('admin.users.store'), [])->assertForbidden();
        $this->actingAs($editor)->get(route('admin.products.index'))->assertOk();
    }

    public function test_every_admin_page_renders(): void
    {
        $admin = User::factory()->admin()->create();
        $order = Order::factory()->create();
        $product = $order->product;
        $collection = ProductCollection::factory()->create();
        $post = Post::factory()->create();
        $testimonial = Testimonial::factory()->create();
        $message = ContactMessage::factory()->create();
        $customRequest = CustomRequest::factory()->create();

        $pages = [
            route('admin.dashboard'), route('admin.dashboard', ['period' => 'year']), route('admin.statistics'), route('admin.statistics', ['days' => 365]),
            route('admin.products.index'), route('admin.products.create'), route('admin.products.edit', $product),
            route('admin.collections.index'), route('admin.collections.create'), route('admin.collections.edit', $collection),
            route('admin.posts.index'), route('admin.posts.create'), route('admin.posts.edit', $post),
            route('admin.testimonials.index'), route('admin.testimonials.create'), route('admin.testimonials.edit', $testimonial),
            route('admin.orders.index'), route('admin.orders.show', $order),
            route('admin.custom-requests.index'), route('admin.custom-requests.show', $customRequest),
            route('admin.messages.index'), route('admin.messages.show', $message),
            route('admin.customers.index'), route('admin.customers.show', $order->customer),
            route('admin.settings.edit'), route('admin.settings.edit', ['onglet' => 'seo']), route('admin.activity'),
            route('admin.users.index'), route('admin.users.create'), route('admin.users.edit', $admin),
        ];

        foreach ($pages as $page) {
            $this->actingAs($admin)->get($page)->assertOk();
        }
    }

    public function test_opening_a_message_marks_it_as_read(): void
    {
        $message = ContactMessage::factory()->create();

        $this->actingAs(User::factory()->create())->get(route('admin.messages.show', $message))->assertOk();

        $this->assertSame('read', $message->fresh()->status->value);
    }
}
