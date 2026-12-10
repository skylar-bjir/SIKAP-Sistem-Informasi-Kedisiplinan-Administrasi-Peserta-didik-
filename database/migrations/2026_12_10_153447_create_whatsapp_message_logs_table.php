<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('whatsapp_message_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->restrictOnDelete();
            $table->foreignId('sent_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('violation_id')->nullable()
                  ->constrained('violations')->nullOnDelete();
            $table->foreignId('warning_letter_id')->nullable()
                  ->constrained('warning_letters')->nullOnDelete();
            $table->string('recipient_phone', 20);
            $table->string('message_type', 30);       // violation_notice, warning_letter
            $table->text('message_body');
            $table->string('status', 20);             // sent, failed
            $table->text('api_response')->nullable(); // balasan API, bukan token
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('whatsapp_message_logs');
    }
};