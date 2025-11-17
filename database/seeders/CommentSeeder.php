<?php

namespace Database\Seeders;

use App\Models\Image;
use App\Models\Comment;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CommentSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
    * Run the database seeds.
    */
    public function run(): void
    {
        // create 25 comments differents
        Comment::factory()
        ->count(25)
        ->create()
        ->each(function ($comment) {
            $comment->image()->create(
                Image::factory()->make()->toArray()
            );

        });

    }
}
