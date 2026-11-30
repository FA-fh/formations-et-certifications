<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CoursSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('cours')->insert([
            [
                'formation_id' => 1, // Ensure this formation_id exists in the formations table
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'formation_id' => 2, // Ensure this formation_id exists in the formations table
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
