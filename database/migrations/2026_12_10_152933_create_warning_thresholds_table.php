<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('warning_thresholds', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50)->unique();                 // contoh: SP 1
            $table->unsignedSmallInteger('min_points')->unique(); // batas poin, diatur Admin
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('warning_thresholds');
    }
};