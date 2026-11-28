<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'work',
            'personal',
            'projects',
            'education',
            'finance',
            'health',
            'fitness',
        ];
        foreach ($categories as $category) {
            Category::create(['name' => $category]);
        }
    }
}
