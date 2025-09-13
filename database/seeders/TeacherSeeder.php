<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class TeacherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        for ($i=0; $i < 10; $i++) {
            \DB::table('teachers')->insert([
                'nip'=> $faker->unique()->randomNumber(9),
                'nama'=> $faker->name,
                'bidang_studi'=> $faker->randomElement(['Matematika','Fisika','Kesehatan']),
                'email'=> $faker->unique()->safeEmail(),
                'created_at'=> now(),
                'updated_at'=> now(),
            ]);
        }
    }
}
