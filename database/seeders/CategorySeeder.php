<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Tafsir',
                'description' => 'Artikel kupasan tafsir ayat-ayat Al-Qur\'an',
            ],
            [
                'name' => 'Fiqh',
                'description' => 'Artikel kupasan hukum Islam (Fiqh) sehari-hari',
            ],
            [
                'name' => 'Kajian Islam',
                'description' => 'Artikel bertema kajian umum keislaman dan akhlak',
            ],
            [
                'name' => 'Umum',
                'description' => 'Artikel umum dan berita seputar dunia Islam',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => Str::slug($category['name'])],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                ]
            );
        }
    }
}
