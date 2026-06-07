<?php

namespace Database\Seeders;

use App\Enums\Category\CategoryFieldsEnum;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonPath = base_path('database/data/categories.json');
        if (File::exists($jsonPath)) {
            $categories = json_decode(File::get($jsonPath), true);
            foreach ($categories as $categoryName) {
                Category::query()->updateOrCreate([
                    CategoryFieldsEnum::NAME->value => $categoryName,
                ]);
            }
        }
    }
}
