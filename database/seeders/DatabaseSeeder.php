<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;


    public function run(): void
    {
        $this->call([
            CategorySeeder::class, // Kør først CategorySeeder for at sikre, at kategorierne er oprettet, før FlowerSeeder kører
            FlowerSeeder::class,
        ]);
    }
}
