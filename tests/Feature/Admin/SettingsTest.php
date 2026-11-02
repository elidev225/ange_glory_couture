<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_settings_saved_in_the_admin_appear_on_the_site(): void
    {
        $this->actingAs(User::factory()->admin()->create())->put(route('admin.settings.update'), [
            'contact__email' => 'atelier@example.com',
            'contact__whatsapp' => '+1 581 000 0000',
            'social__instagram' => 'https://instagram.com/angeglorycouture',
            'home__hero_title' => ['fr' => 'Un titre tout neuf', 'en' => 'A brand new title'],
            'faq' => [['q' => ['fr' => 'Livrez-vous ?', 'en' => 'Do you deliver?'], 'a' => ['fr' => 'Oui.', 'en' => 'Yes.']]],
            'seo' => ['home' => ['title' => ['fr' => 'Robes sur mesure à Québec', 'en' => '']]],
        ])->assertRedirect();

        $this->withSession(['locale' => 'fr'])->get('/')
            ->assertSee('Un titre tout neuf')
            ->assertSee('atelier@example.com')
            ->assertSee('https://instagram.com/angeglorycouture')
            ->assertSee('<title>Robes sur mesure à Québec · Ange Glory Couture</title>', false);

        $this->withSession(['locale' => 'fr'])->get('/processus')->assertSee('Livrez-vous ?');
    }

    public function test_invalid_links_are_rejected(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.settings.update'), ['social__facebook' => 'pas un lien'])
            ->assertSessionHasErrors('social__facebook');
    }
}
