<?php

namespace Database\Seeders;

use App\Models\Currency;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(SettingSeeder::class);

        Currency::firstOrCreate(
            ['symbol' => 'USD'],
            ['name' => 'US Dollar', 'is_active' => true],
        );
    }
}
