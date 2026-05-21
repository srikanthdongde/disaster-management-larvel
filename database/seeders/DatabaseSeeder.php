<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * DatabaseSeeder — Unit VI: Seeding
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DisasterSeeder::class,
            AlertSeeder::class,
            ResourceSeeder::class,
            AdminUserSeeder::class,
        ]);
    }
}
