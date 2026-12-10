<?php

namespace Database\Seeders;

use App\Models\Classroom;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Database\Seeder;

class SchoolSeeder extends Seeder
{
    public function run(): void
    {
        // Semua data di bawah ini FIKTIF
        $teacherA = Teacher::updateOrCreate(
            ['nip' => '198001012005011001'],
            ['name' => 'Budi Santoso, S.Pd.', 'phone' => '6281200000001']
        );
        $teacherB = Teacher::updateOrCreate(
            ['nip' => '198505052010012002'],
            ['name' => 'Siti Aminah, S.Pd.', 'phone' => '6281200000002']
        );

        $classA = Classroom::updateOrCreate(
            ['name' => 'X IPA 1', 'academic_year' => '2026/2027'],
            ['grade_level' => 10, 'homeroom_teacher_id' => $teacherA->id]
        );
        $classB = Classroom::updateOrCreate(
            ['name' => 'XI IPS 1', 'academic_year' => '2026/2027'],
            ['grade_level' => 11, 'homeroom_teacher_id' => $teacherB->id]
        );

        $students = [
            ['2601001', 'Ahmad Fauzi',     'male',   $classA],
            ['2601002', 'Dewi Lestari',    'female', $classA],
            ['2601003', 'Rizky Pratama',   'male',   $classA],
            ['2601004', 'Putri Ayu',       'female', $classA],
            ['2501001', 'Muhammad Rafi',   'male',   $classB],
            ['2501002', 'Nur Aisyah',      'female', $classB],
            ['2501003', 'Dimas Saputra',   'male',   $classB],
            ['2501004', 'Rahma Wati',      'female', $classB],
        ];

        foreach ($students as $i => [$nis, $name, $gender, $class]) {
            Student::updateOrCreate(
                ['student_number' => $nis],
                [
                    'classroom_id'   => $class->id,
                    'name'           => $name,
                    'gender'         => $gender,
                    'guardian_name'  => 'Wali ' . $name,
                    'guardian_phone' => '628120000010' . ($i + 1),
                    'is_active'      => true,
                ]
            );
        }
    }
}