<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\Product;
use App\Models\ProductCollection;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

/**
 * Example content to preview the site before the real designs are added.
 * Run with: php artisan db:seed --class=DemoContentSeeder
 * Everything it creates is marked "(exemple)" and can be deleted from the admin.
 */
class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        $collections = ProductCollection::query()->pluck('id', 'slug');

        $highlighted = ProductCollection::query()->where('is_highlighted', true)->first();
        $highlighted?->update(['description' => [
            'fr' => "L’élégance à l’état pur. Des robes fluides et lumineuses, pensées pour les mariages, les cérémonies et les grandes célébrations.\n\nDrapés, dentelles et silhouettes épurées : chaque pièce peut être adaptée à votre silhouette, en longueur, en tissu, en couleur et dans ses moindres détails.",
            'en' => "Pure elegance. Flowing, luminous dresses designed for weddings, ceremonies and grand celebrations.\n\nDrapes, lace and clean silhouettes: every piece can be adapted to your figure, in length, fabric, colour and every last detail.",
        ]]);

        $products = [
            ['Robe Aurore (exemple)', 'Aurore dress (example)', ['nouveautes', 'mariee']],
            ['Robe Céleste (exemple)', 'Céleste dress (example)', ['nouveautes', 'soiree']],
            ['Ensemble Iris (exemple)', 'Iris set (example)', ['cocktail']],
            ['Robe Lumière (exemple)', 'Lumière dress (example)', ['soiree']],
        ];

        foreach ($products as $index => [$french, $english, $slugs]) {
            $product = Product::query()->firstOrCreate(['slug' => str($french)->slug()->toString()], [
                'name' => ['fr' => $french, 'en' => $english],
                'description' => [
                    'fr' => 'Modèle d’exemple à remplacer par une vraie création depuis l’admin.',
                    'en' => 'Example design, to be replaced with a real creation from the admin.',
                ],
                'fabrics' => ['fr' => 'Satin, dentelle', 'en' => 'Satin, lace'],
                'is_published' => true,
                'is_featured' => true,
                'sort_order' => $index,
            ]);

            $product->collections()->syncWithoutDetaching($collections->only($slugs)->values());
        }

        Testimonial::query()->firstOrCreate(['name' => 'Exemple'], [
            'occasion' => ['fr' => 'Mariage', 'en' => 'Wedding'],
            'quote' => [
                'fr' => 'Témoignage d’exemple : remplacez-le par les mots d’une vraie cliente depuis l’admin.',
                'en' => 'Example testimonial: replace it with a real client’s words from the admin.',
            ],
            'rating' => 5,
            'is_published' => true,
        ]);

        Post::query()->firstOrCreate(['slug' => 'defile-exemple'], [
            'title' => ['fr' => 'Défilé (exemple)', 'en' => 'Runway show (example)'],
            'excerpt' => ['fr' => 'Actualité d’exemple à remplacer depuis l’admin.', 'en' => 'Example news item to replace from the admin.'],
            'body' => ['fr' => 'Racontez ici l’événement, ajoutez des photos et une vidéo.', 'en' => 'Tell the story of the event here, add photos and a video.'],
            'event_date' => now()->subWeeks(2),
            'location' => 'Québec',
            'is_published' => true,
        ]);
    }
}
