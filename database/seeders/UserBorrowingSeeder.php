<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserBorrowingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run() {
        \App\Models\User::factory(10)->create()->each(function ($user) {
            \App\Models\Borrowing::factory(rand(1, 5))->create([
                'user_id' => $user->id,
                'book_id' => \App\Models\Book::inRandomOrder()->first()->id,
            ]);
        });
    }
}
