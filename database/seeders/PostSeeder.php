<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\Category;
use Faker\Factory as Faker;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $faker = Faker::create();

        // Ambil semua kategori
        $categories = Category::all();

        foreach ($categories as $category) {
            for ($i = 0; $i < 3; $i++) {
                Post::create([
                    'title' => $faker->sentence(),
                    'content' => $faker->paragraph(4),
                    'category_id' => $category->id,
                ]);
            }
        }
    }
}
