<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::create([
            "name" => 'Voznja za deciji uzrast',
        ]);
        Category::create([
            'name' => 'Voznja za tinejdzerski uzrast',
        ]);
        Category::create([
            'name' => 'Voznja za odrasle',
        ]);
        Category::create([
            'name' => 'Grupne rezervacije',
        ]);
    }
}

