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
            'name_uz' => 'Fast Food',
            'name_ru' => 'Фастфуд',
            'name_en' => 'Fast Food'
        ]);
        
        Category::create([
            'name_uz' => 'Milliy taomlar',
            'name_ru' => 'Национальные блюда',
            'name_en' => 'National dishes'
        ]);
        
        Category::create([
            'name_uz' => 'Ichimliklar',
            'name_ru' => 'Напитки',
            'name_en' => 'Drinks'
        ]);
    }
}
