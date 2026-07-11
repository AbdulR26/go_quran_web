<?php

namespace Database\Seeders;

use App\Models\ArticleStatus;
use Illuminate\Database\Seeder;

class ArticleStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = [
            [
                'name' => 'Draft',
                'slug' => 'draft',
                'color' => 'secondary', // gray
            ],
            [
                'name' => 'Pending Review',
                'slug' => 'pending',
                'color' => 'warning', // yellow/orange
            ],
            [
                'name' => 'Published',
                'slug' => 'published',
                'color' => 'success', // green
            ],
            [
                'name' => 'Rejected',
                'slug' => 'rejected',
                'color' => 'danger', // red
            ],
        ];

        foreach ($statuses as $status) {
            ArticleStatus::updateOrCreate(['slug' => $status['slug']], $status);
        }
    }
}
