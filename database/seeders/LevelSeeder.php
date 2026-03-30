<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Level;

class LevelSeeder extends Seeder
{
    public function run(): void
    {
        Level::create(['level' => 'administrator']);
        Level::create(['level' => 'petugas']);
    }
}