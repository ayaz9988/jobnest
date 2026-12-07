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
        $this->call([
            AdminSeeder::class,
            SkillSeeder::class,
            CategorySeeder::class,
            DemoUserSeeder::class,
            JobListingSeeder::class,
            ResumeSeeder::class,
            ApplicationSeeder::class,
            SavedJobListingSeeder::class,
        ]);
    }
}
