<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('study_program_courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('study_program_id')->constrained()->cascadeOnDelete();
            $table->string('code', 30);
            $table->string('name');
            $table->unsignedTinyInteger('semester')->default(1);
            $table->unsignedTinyInteger('credits')->default(2);
            $table->string('credit_breakdown', 50)->nullable();
            $table->timestamps();

            $table->unique(['study_program_id', 'code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_program_courses');
    }
};
