<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $studen = [
    [
        'name' => 'Dara',
        'gender' => 'Male',
        'image' => 'https://i.pinimg.com/736x/4f/6d/a2/4f6da24d2d4e73aaed1ea40c1a08f299.jpg',
    ],
    [
        'name' => 'Sokha',
        'gender' => 'Female',
        'image' => 'https://i.pinimg.com/736x/4f/6d/a2/4f6da24d2d4e73aaed1ea40c1a08f299.jpg',
    ],
    [
        'name' => 'Vanna',
        'gender' => 'Male',
        'image' => 'https://i.pinimg.com/736x/4f/6d/a2/4f6da24d2d4e73aaed1ea40c1a08f299.jpg',
    ],
    [
        'name' => 'Sreyneang',
        'gender' => 'Female',
        'image' => 'https://i.pinimg.com/736x/4f/6d/a2/4f6da24d2d4e73aaed1ea40c1a08f299.jpg',
    ],
    [
        'name' => 'Borey',
        'gender' => 'Male',
        'image' => 'https://i.pinimg.com/736x/4f/6d/a2/4f6da24d2d4e73aaed1ea40c1a08f299.jpg',
    ],
];
    }
}
