<?php

namespace Tests\Feature\Admin;

use App\Models\Product;
use App\Models\ProductCollection;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CollectionProductsTest extends TestCase
{
    use RefreshDatabase;

    public function test_collection_page_lists_its_models_in_their_order(): void
    {
        $collection = ProductCollection::factory()->create();
        $second = Product::factory()->create(['name' => ['fr' => 'Robe Seconde', 'en' => '']]);
        $first = Product::factory()->create(['name' => ['fr' => 'Robe Première', 'en' => '']]);
        $collection->products()->attach([$second->id => ['sort_order' => 2], $first->id => ['sort_order' => 1]]);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.collections.show', $collection))
            ->assertOk()
            ->assertSeeInOrder(['Robe Première', 'Robe Seconde']);
    }

    public function test_reordering_changes_the_order_on_the_public_site(): void
    {
        $collection = ProductCollection::factory()->create();
        [$a, $b, $c] = Product::factory()->count(3)->create();
        $collection->products()->attach([$a->id => ['sort_order' => 1], $b->id => ['sort_order' => 2], $c->id => ['sort_order' => 3]]);

        $this->actingAs(User::factory()->create())
            ->put(route('admin.collections.reorder', $collection), ['products' => [$c->id, $a->id, $b->id]])
            ->assertRedirect();

        $this->withSession(['locale' => 'fr'])
            ->get(route('collections.show', $collection))
            ->assertSeeInOrder([$c->tr('name'), $a->tr('name'), $b->tr('name')]);
    }

    public function test_reordering_ignores_models_from_other_collections(): void
    {
        $collection = ProductCollection::factory()->create();
        $inside = Product::factory()->create();
        $outside = Product::factory()->create();
        $collection->products()->attach($inside->id, ['sort_order' => 1]);

        $this->actingAs(User::factory()->create())
            ->put(route('admin.collections.reorder', $collection), ['products' => [$outside->id, $inside->id]]);

        $this->assertFalse($collection->products()->whereKey($outside->id)->exists());
    }

    public function test_model_created_from_a_collection_is_added_at_the_end_and_returns_there(): void
    {
        $collection = ProductCollection::factory()->create();
        $existing = Product::factory()->create();
        $collection->products()->attach($existing->id, ['sort_order' => 1]);

        $this->actingAs(User::factory()->create())
            ->post(route('admin.products.store'), [
                'name' => ['fr' => 'Robe Nouvelle', 'en' => ''],
                'collections' => [$collection->id],
                'return_collection' => $collection->id,
            ])
            ->assertRedirect(route('admin.collections.show', $collection));

        $created = Product::query()->where('slug', 'robe-nouvelle')->sole();
        $this->assertSame(2, $collection->products()->whereKey($created->id)->first()->pivot->sort_order);
    }

    public function test_existing_models_can_be_added_and_removed(): void
    {
        $collection = ProductCollection::factory()->create();
        $product = Product::factory()->create();
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('admin.collections.products.attach', $collection), ['products' => [$product->id]]);
        $this->assertTrue($collection->products()->whereKey($product->id)->exists());

        $this->actingAs($user)->delete(route('admin.collections.products.detach', [$collection, $product]));
        $this->assertFalse($collection->products()->whereKey($product->id)->exists());
        $this->assertModelExists($product);
    }
}
