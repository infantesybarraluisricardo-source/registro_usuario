<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\career;

class CareerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Career::create(['name' => 'desarrollo de software']);
        Career::create(['name' => 'diseño grafico']);
        Career::create(['name' => 'administracion industrial']);
    }
}
