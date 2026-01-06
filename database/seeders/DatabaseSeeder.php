<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\BidangPenelitian;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            BidangPenelitianSeeder::class,  // Perbaiki ini
            DosenSeeder::class,
            UserSeeder::class,
            TestingSeeder::class,
            NotificationSeeder::class,
        ]);
    }
}