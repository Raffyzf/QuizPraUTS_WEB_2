<?php

namespace Database\Seeders;

use App\Models\Bangunan;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $faker = Faker::create('ru_RU');
        for ($i = 0; $i < 100; $i++) {
            Bangunan::create([
                'alamat' => $faker->address(),
                'luas_kamar' => $faker->randomFloat(2, 10, 100),
                'jenis_kamar' => $faker->randomElement(['campuran', 'putra', 'putri']),
                'is_full' => $faker->boolean(),
                'harga' => $faker->numberBetween(100000, 1000000),
            ]);
        }
        
    }
}
