<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campus_profiles', function (Blueprint $table) {
            $table->id();
            $table->text('greeting');
            $table->string('director_name');
            $table->text('vision');
            $table->text('mission');
            $table->string('address');
            $table->string('phone');
            $table->string('email');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campus_profiles');
    }
};
