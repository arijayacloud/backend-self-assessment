<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Criteria;

class CriteriaSeeder extends Seeder
{
    public function run(): void
    {
        Criteria::insert([
            ['name' => 'Kehadiran', 'weight' => 3],
            ['name' => 'Administrasi', 'weight' => 2],
            ['name' => 'Tanggung Jawab', 'weight' => 2],
            ['name' => 'Kompetensi', 'weight' => 4],
        ]);
    }
}