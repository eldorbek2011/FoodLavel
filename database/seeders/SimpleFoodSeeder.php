<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Food;
use App\Models\Category;

class SimpleFoodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::all();
        
        if ($categories->isEmpty()) {
            echo "No categories found. Please run CategorySeeder first.\n";
            return;
        }
        
        // Create sample foods
        Food::create([
            'name_uz' => 'Osh',
            'name_ru' => 'Плов',
            'name_en' => 'Plov',
            'description' => 'Traditional Uzbek rice dish with meat and vegetables',
            'category_id' => $categories->first()->id,
            'sizes_prices' => '[{"size":"Small","price":8.99},{"size":"Medium","price":12.99},{"size":"Large","price":16.99}]'
        ]);
        
        Food::create([
            'name_uz' => 'Shorva',
            'name_ru' => 'Щи',
            'name_en' => 'Soup',
            'description' => 'Traditional soup with meat and vegetables',
            'category_id' => $categories->first()->id,
            'sizes_prices' => '[{"size":"Small","price":5.99},{"size":"Medium","price":8.99},{"size":"Large","price":11.99}]'
        ]);
        
        Food::create([
            'name_uz' => 'Lagmon',
            'name_ru' => 'Лагман',
            'name_en' => 'Lagman',
            'description' => 'Hand-pulled noodles with meat and vegetables',
            'category_id' => $categories->first()->id,
            'sizes_prices' => '[{"size":"Small","price":7.99},{"size":"Medium","price":10.99},{"size":"Large","price":13.99}]'
        ]);
    }
}
