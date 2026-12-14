<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Categories must exist first: products.category_id references categories.id.
        $this->call([
            SiteContentSeeder::class,
            ProductSeeder::class,
            AdminSeeder::class,
        ]);
    }
}
