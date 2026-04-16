<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\QuestionnaireCategory;

class QuestionnaireSeeder extends Seeder
{
    public function run(): void
    {
        $pribadi = QuestionnaireCategory::where('name', 'Pribadi')->first()->id;
        $profesional = QuestionnaireCategory::where('name', 'Profesional')->first()->id;
        $sosial = QuestionnaireCategory::where('name', 'Sosial')->first()->id;
        $pedagogik = QuestionnaireCategory::where('name', 'Pedagogik')->first()->id;

        DB::table('questionnaires')->insert([

            // =========================
            // 🟢 PRIBADI
            // =========================
            [
                'name' => 'Disiplin dalam bekerja',
                'type' => 'positive',
                'weight' => 5,
                'category_id' => $pribadi,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Bertanggung jawab terhadap tugas',
                'type' => 'positive',
                'weight' => 5,
                'category_id' => $pribadi,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Kurang disiplin waktu kerja',
                'type' => 'negative',
                'weight' => 4,
                'category_id' => $pribadi,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // =========================
            // 🔵 PROFESIONAL
            // =========================
            [
                'name' => 'Menguasai materi ajar dengan baik',
                'type' => 'positive',
                'weight' => 5,
                'category_id' => $profesional,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Melakukan evaluasi pembelajaran secara rutin',
                'type' => 'positive',
                'weight' => 4,
                'category_id' => $profesional,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Kurang menguasai materi ajar',
                'type' => 'negative',
                'weight' => 5,
                'category_id' => $profesional,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // =========================
            // 🟡 SOSIAL
            // =========================
            [
                'name' => 'Bekerja sama dengan rekan kerja',
                'type' => 'positive',
                'weight' => 4,
                'category_id' => $sosial,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Komunikasi baik dengan siswa dan orang tua',
                'type' => 'positive',
                'weight' => 4,
                'category_id' => $sosial,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Kurang mampu bekerja sama dalam tim',
                'type' => 'negative',
                'weight' => 3,
                'category_id' => $sosial,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // =========================
            // 🟣 PEDAGOGIK
            // =========================
            [
                'name' => 'Mampu mengelola kelas dengan baik',
                'type' => 'positive',
                'weight' => 5,
                'category_id' => $pedagogik,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Menggunakan metode pembelajaran yang variatif',
                'type' => 'positive',
                'weight' => 5,
                'category_id' => $pedagogik,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Kurang mampu mengelola kelas',
                'type' => 'negative',
                'weight' => 4,
                'category_id' => $pedagogik,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}