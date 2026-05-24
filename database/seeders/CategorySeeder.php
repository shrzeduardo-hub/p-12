<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Teknologi',
                'slug' => 'teknologi',
                'description' => 'Berita terkini tentang perkembangan teknologi dan inovasi'
            ],
            [
                'name' => 'Bisnis',
                'slug' => 'bisnis',
                'description' => 'Update bisnis, ekonomi, dan keuangan terkini'
            ],
            [
                'name' => 'Gaya Hidup',
                'slug' => 'gaya-hidup',
                'description' => 'Tips dan inspirasi untuk gaya hidup yang lebih baik'
            ],
            [
                'name' => 'Kesehatan',
                'slug' => 'kesehatan',
                'description' => 'Informasi kesehatan, tips medis, dan wellness'
            ],
            [
                'name' => 'Olahraga',
                'slug' => 'olahraga',
                'description' => 'Berita olahraga nasional dan internasional'
            ],
            [
                'name' => 'Hiburan',
                'slug' => 'hiburan',
                'description' => 'Berita hiburan, film, musik, dan selebriti'
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
