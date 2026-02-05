<?php

namespace Database\Seeders;

use App\Models\GemaBooks;
use App\Models\GemaCategory;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = \App\Models\GemaCategory::all();
        GemaBooks::factory()->count(50)->create()->each(function ($book) use ($categories) {
            
            $book->categories()->attach(
                $categories->random(rand(1, 3))->pluck('id')->toArray()
            );
        });
    }
}
