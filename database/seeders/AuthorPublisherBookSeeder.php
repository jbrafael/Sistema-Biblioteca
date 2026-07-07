<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AuthorPublisherBookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run() {
        \App\Models\Author::factory(100)->create()->each(function ($author) {
            $publisher = \App\Models\Publisher::factory()->create();
            $author->books()->createMany(
                \App\Models\Book::factory(10)->make([
                    'category_id' => \App\Models\Category::inRandomOrder()->first()->id,
                    'publisher_id' => $publisher->id,
                ])->toArray()
            );
        });
    }
}
