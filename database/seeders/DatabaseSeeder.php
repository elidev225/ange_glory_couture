<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\ProductCollection;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Create the first administrator and the starter collections.
     */
    public function run(): void
    {
        if (! User::query()->exists()) {
            $admin = config('auth.first_admin');
            $password = $admin['password'] ?: Str::password(14, symbols: false);

            User::query()->create([
                'name' => $admin['name'],
                'email' => $admin['email'],
                'password' => $password,
                'role' => UserRole::Admin,
                'is_active' => true,
            ]);

            $this->command?->info('Compte admin créé : '.$admin['email'].' / mot de passe : '.$password);
        }

        $collections = [
            ['Nouveautés', 'New arrivals', true],
            ['Mariée', 'Bridal', false],
            ['Soirée', 'Evening', false],
            ['Cocktail', 'Cocktail', false],
        ];

        foreach ($collections as $index => [$french, $english, $highlighted]) {
            ProductCollection::query()->firstOrCreate(['slug' => Str::slug($french)], [
                'name' => ['fr' => $french, 'en' => $english],
                'description' => ['fr' => '', 'en' => ''],
                'is_published' => true,
                'is_highlighted' => $highlighted,
                'sort_order' => $index,
            ]);
        }
    }
}
