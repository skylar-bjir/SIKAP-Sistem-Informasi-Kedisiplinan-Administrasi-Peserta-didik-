<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('classrooms', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50);                      // contoh: X IPA 1
            $table->unsignedTinyInteger('grade_level');      // contoh: 10, 11, 12
            $table->string('academic_year', 9);              // contoh: 2026/2027
            $table->foreignId('homeroom_teacher_id')
                  ->nullable()
                  ->constrained('teachers')
                  ->nullOnDelete();
            $table->timestamps();

            // Nama kelas tidak boleh ganda dalam tahun ajaran yang sama
            $table->unique(['name', 'academic_year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('classrooms');
    }
};