<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TranslationTest extends TestCase
{
    use RefreshDatabase;

    public function test_text_is_translated_with_deepl(): void
    {
        config(['services.deepl.key' => 'test-key:fx']);
        Http::fake(['api-free.deepl.com/*' => Http::response(['translations' => [['text' => 'Nouvelles pièces']]])]);

        $this->actingAs(User::factory()->create())
            ->postJson(route('admin.translate'), ['text' => 'New pieces', 'from' => 'en', 'to' => 'fr'])
            ->assertOk()
            ->assertJson(['translation' => 'Nouvelles pièces']);

        Http::assertSent(fn (Request $request): bool => $request['source_lang'] === 'EN'
            && $request['target_lang'] === 'FR'
            && $request->hasHeader('Authorization', 'DeepL-Auth-Key test-key:fx'));
    }

    public function test_missing_key_is_reported_to_the_form(): void
    {
        config(['services.deepl.key' => null]);

        $this->actingAs(User::factory()->create())
            ->postJson(route('admin.translate'), ['text' => 'Bonjour', 'from' => 'fr', 'to' => 'en'])
            ->assertStatus(503)
            ->assertJson(['error' => 'not_configured']);
    }

    public function test_deepl_errors_do_not_break_the_form(): void
    {
        config(['services.deepl.key' => 'test-key:fx']);
        Http::fake(['api-free.deepl.com/*' => Http::response([], 456)]);

        $this->actingAs(User::factory()->create())
            ->postJson(route('admin.translate'), ['text' => 'Bonjour', 'from' => 'fr', 'to' => 'en'])
            ->assertStatus(502);
    }

    public function test_guests_cannot_use_the_translation_endpoint(): void
    {
        $this->postJson(route('admin.translate'), ['text' => 'Bonjour', 'from' => 'fr', 'to' => 'en'])->assertUnauthorized();
    }
}
