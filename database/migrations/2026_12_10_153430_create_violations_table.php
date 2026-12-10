<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('violations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->restrictOnDelete();
            $table->foreignId('violation_category_id')
                  ->constrained('violation_categories')->restrictOnDelete();
            $table->foreignId('recorded_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('osis_report_id')->nullable()->unique()
                  ->constrained('osis_reports')->nullOnDelete();
            $table->date('incident_date');
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('points');   // salinan bobot saat dicatat
            $table->timestamps();

            $table->index(['student_id', 'incident_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('violations');
    }
};