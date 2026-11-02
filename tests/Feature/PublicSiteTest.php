<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\Product;
use App\Models\ProductCollection;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    private const BROWSER = ['User-Agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_0 like Mac OS X) Mobile'];

    public function test_public_pages_render_with_published_content(): void
    {
        $collection = ProductCollection::factory()->create(['is_highlighted' => true]);
        $product = Product::factory()->featured()->create();
        $product->collections()->attach($collection);
        $post = Post::factory()->create();

        foreach (['/', '/collections', route('collections.show', $collection), route('products.show', $product), '/processus', '/a-propos', '/actualites', route('posts.show', $post), '/contact'] as $url) {
            $this->get($url)->assertOk();
        }

        $this->get('/')->assertSee($product->tr('name'))->assertSee($collection->tr('name'));
    }

    public function test_draft_products_are_hidden(): void
    {
        $product = Product::factory()->draft()->create();

        $this->get(route('products.show', $product))->assertNotFound();
        $this->get('/recherche?q='.urlencode($product->tr('name')))->assertDontSee(route('products.show', $product));
    }

    public function test_search_matches_accented_words(): void
    {
        Product::factory()->create(['name' => ['fr' => 'Robe Soirée Étoile', 'en' => 'Star evening dress']]);

        $this->withSession(['locale' => 'fr'])->get('/recherche?q=Soirée')->assertOk()->assertSee('Robe Soirée Étoile');
    }

    public function test_search_ignores_letter_case(): void
    {
        Product::factory()->create(['name' => ['fr' => 'Robe Aurore', 'en' => 'Aurora dress']]);

        $this->withSession(['locale' => 'fr'])->get('/recherche?q=robe')->assertSee('Robe Aurore');
        $this->withSession(['locale' => 'fr'])->get('/recherche?q=AURORE')->assertSee('Robe Aurore');
    }

    public function test_visitor_can_switch_language(): void
    {
        $this->get('/langue/en')->assertRedirect();

        $this->get('/collections')->assertSee('Our collections');
    }

    public function test_product_page_views_are_recorded_for_statistics(): void
    {
        $product = Product::factory()->create();

        $this->withHeaders(self::BROWSER)->get(route('products.show', $product))->assertOk();

        $this->assertSame(1, $product->fresh()->views_count);
        $this->assertDatabaseHas(Visit::class, ['product_id' => $product->id, 'device' => 'mobile']);
    }

    public function test_bots_are_not_counted_as_visits(): void
    {
        $this->withHeaders(['User-Agent' => 'Googlebot/2.1'])->get('/')->assertOk();

        $this->assertDatabaseCount(Visit::class, 0);
    }
}
