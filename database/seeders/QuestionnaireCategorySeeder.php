<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuestionnaireCategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('questionnaire_categories')->insert([
            ['name' => 'Pribadi', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Profesional', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Sosial', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Pedagogik', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}