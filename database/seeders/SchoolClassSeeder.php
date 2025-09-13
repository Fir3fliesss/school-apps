<?php

namespace Database\Seeders;

use App\Models\SchoolClass;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SchoolClassSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $classes = [
            '10 RPL 1',
            '10 RPL 2',
            '11 RPL 1',
            '11 RPL 2',
            '12 RPL 1',
            '12 RPL 2',
            '10 TKJ 1',
            '10 TKJ 2',
            '11 TKJ 1',
            '11 TKJ 2',
            '12 TKJ 1',
            '12 TKJ 2',
        ];

        foreach ($classes as $class) {
            SchoolClass::create([
                'name' => $class,
            ]);
        }
    }
}
