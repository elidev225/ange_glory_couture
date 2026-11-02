<?php

namespace Tests\Feature\Admin;

use App\Models\ActivityLog;
use App\Models\Product;
use App\Models\ProductCollection;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CatalogManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_creating_a_product_with_photos_and_collections(): void
    {
        Storage::fake('public');
        $collection = ProductCollection::factory()->create();

        $this->actingAs(User::factory()->create())->post(route('admin.products.store'), [
            'name' => ['fr' => 'Robe Aurore', 'en' => 'Aurora dress'],
            'description' => ['fr' => 'Une robe fluide.', 'en' => ''],
            'is_published' => '1',
            'is_featured' => '1',
            'collections' => [$collection->id],
            'images' => [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.jpg')],
        ])->assertRedirect();

        $product = Product::query()->sole();
        $this->assertSame('robe-aurore', $product->slug);
        $this->assertSame('Aurora dress', $product->tr('name', 'en'));
        $this->assertTrue($product->collections->contains($collection));
        $this->assertCount(2, $product->images);
        $this->assertSame(1, $product->images()->where('is_primary', true)->count());
        Storage::disk('public')->assertExists($product->images->first()->path);
        $this->assertDatabaseHas(ActivityLog::class, ['action' => 'created', 'subject_id' => $product->id]);
    }

    public function test_one_language_is_enough_for_the_name(): void
    {
        $this->actingAs(User::factory()->create())->post(route('admin.products.store'), [
            'name' => ['fr' => '', 'en' => 'Only English'],
        ])->assertSessionHasNoErrors();

        $this->assertSame('Only English', Product::query()->sole()->tr('name', 'fr'));
    }

    public function test_a_name_is_required_in_at_least_one_language(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('admin.products.store'), ['name' => ['fr' => '', 'en' => '']])
            ->assertSessionHasErrors(['name.fr', 'name.en']);
    }

    public function test_slugs_stay_unique(): void
    {
        Product::factory()->create(['slug' => 'robe-aurore']);

        $this->actingAs(User::factory()->create())->post(route('admin.products.store'), ['name' => ['fr' => 'Robe Aurore', 'en' => '']]);

        $this->assertDatabaseHas(Product::class, ['slug' => 'robe-aurore-2']);
    }

    public function test_only_one_collection_is_highlighted_on_the_home_page(): void
    {
        $current = ProductCollection::factory()->create(['is_highlighted' => true]);
        $other = ProductCollection::factory()->create();

        $this->actingAs(User::factory()->create())->put(route('admin.collections.update', $other), [
            'name' => $other->name,
            'is_published' => '1',
            'is_highlighted' => '1',
        ])->assertRedirect();

        $this->assertFalse($current->fresh()->is_highlighted);
        $this->assertTrue($other->fresh()->is_highlighted);
    }
}
