<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\Image;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PostSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
    * Run the database seeds.
    */
    public function run(): void
    {
        // create 10 posts differents

        Post::factory()
        ->count(10)
        ->create()
        ->each(function ($post) {
            
            $post->images()->createMany(
                Image::factory()->count(3)->make()->toArray()
            );
        });
        }
}
