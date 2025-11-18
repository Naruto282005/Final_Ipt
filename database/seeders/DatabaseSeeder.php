<?php

namespace Database\Seeders;

// Note: You might need to adjust the 'use' statements based on your Laravel version
use Illuminate\Database\Seeder;
// use Illuminate\Support\Facades\DB; // You might need this if using older version
// use Illuminate\Support\Str; // You might need this if using older version

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // THIS IS THE CRUCIAL PART
        $this->call([
            CategorySeeder::class,
        ]);
        
        // If you want to seed dummy transactions using the factory:
        // \App\Models\Transaction::factory(10)->create(); 
    }
}
