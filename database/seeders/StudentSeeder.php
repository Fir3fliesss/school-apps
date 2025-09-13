<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        for ($i=0; $i < 20; $i++) {
            \DB::table('students')->insert([
                'nik'=> $faker->unique()->randomNumber(8),
                'nama'=> $faker->name,
                'tanggal_lahir'=> $faker->date('y-m-d', '2007-01-01'),
                'gender'=> $faker->randomElement(['P', 'L']),
                'alamat'=> $faker->address(),
                'email'=> $faker->unique()->safeEmail(),
                'created_at'=> now(),
                'updated_at'=> now(),
            ]);
        }
    }
}
