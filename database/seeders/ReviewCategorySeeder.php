<?php

namespace Database\Seeders;

use App\Models\ReviewCategory;
use Illuminate\Database\Seeder;

class ReviewCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Examination Result',
            'Academic Record',
        ];

        foreach ($categories as $category) {
            ReviewCategory::firstOrCreate([
                'category_name' => $category,
            ]);
        }
    }
}
