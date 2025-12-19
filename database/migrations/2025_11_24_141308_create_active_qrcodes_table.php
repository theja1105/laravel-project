<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('active_qrcodes', function (Blueprint $table) {
        $table->id();
        $table->foreignId('course_id')->constrained()->cascadeOnDelete();
        $table->foreignId('lecturer_id')->constrained('lecturers')->cascadeOnDelete();
        $table->string('token')->unique();
        $table->timestamp('expires_at');
        $table->timestamps(); // ← THIS LINE WAS MISSING!
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('active_qrcodes');
    }
};
