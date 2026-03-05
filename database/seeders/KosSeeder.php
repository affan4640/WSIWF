<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Seeder;
use App\Models\Kos;

class KosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
     public function run(): void
    {
        Kos::factory()->count(20)->create();
    }
}
