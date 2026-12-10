<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classroom_id')
                  ->constrained('classrooms')
                  ->restrictOnDelete();
            $table->string('student_number', 20)->unique();  // NIS
            $table->string('name');
            $table->string('gender', 10);                    // male / female
            $table->string('guardian_name')->nullable();
            $table->string('guardian_phone', 20)->nullable(); // format 628xxxxxxxxxx
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};