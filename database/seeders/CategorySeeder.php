<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['name' => 'Groceries'],
            ['name' => 'Transport'],
            ['name' => 'Entertainment'],
            ['name' => 'Housing/Rent'],
            ['name' => 'Subscriptions'],
            ['name' => 'Personal Care'],
            ['name' => 'Salary'],
        ];

        foreach ($data as $item) {
            Category::create($item);
        }
    }
}
