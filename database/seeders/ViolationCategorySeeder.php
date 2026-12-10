<?php

namespace Database\Seeders;

use App\Models\ViolationCategory;
use Illuminate\Database\Seeder;

class ViolationCategorySeeder extends Seeder
{
    public function run(): void
    {
        // CONTOH SAJA. Nama dan bobot poin harus disesuaikan
        // dengan tata tertib sekolah (diatur Admin lewat aplikasi).
        $categories = [
            ['name' => 'Terlambat datang ke sekolah',        'points' => 5],
            ['name' => 'Seragam atau atribut tidak lengkap', 'points' => 5],
            ['name' => 'Tidak mengikuti pelajaran (membolos)', 'points' => 20],
            ['name' => 'Merokok di lingkungan sekolah',      'points' => 30],
            ['name' => 'Berkelahi',                          'points' => 50],
        ];

        foreach ($categories as $data) {
            ViolationCategory::updateOrCreate(
                ['name' => $data['name']],
                ['points' => $data['points'], 'is_active' => true]
            );
        }
    }
}