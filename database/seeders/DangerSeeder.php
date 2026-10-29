<?php

namespace Database\Seeders;

use App\Models\Danger;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DangerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['*', '**', '***'] as $niveau) {
            Danger::firstOrCreate(['niveau' => $niveau]);
        }
    }
}
