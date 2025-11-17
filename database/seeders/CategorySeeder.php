<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    use WithoutModelEvents;

    /**
    * Run the database seeds.
    */
    public function run(): void
    {
        Category::factory()->create(['name' => 'Techniques']);
        Category::factory()->create(['name' => 'Scientifics']);
        Category::factory()->create(['name' => 'Sports']);
    }
}




