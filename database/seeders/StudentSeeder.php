<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $faker = \Faker\Factory::create('id_ID');

        for ($i = 0; $i < 20; $i++) {
            Student::create([
                'nim'          => $faker->randomNumber(8, true),
                'nama'         => $faker->name,
                'prodi'        => $faker->randomElement(['TRM','TRMK','TL','TRPL']),
                'tanggal_lahir'=> $faker->date,
                'email'        => $faker->unique()->safeEmail(),
                'alamat'       => $faker->address(),
            ]);
        }
    }
}