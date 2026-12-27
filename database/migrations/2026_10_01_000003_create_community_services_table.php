<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('community_services', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('title');
            $table->string('slug')->unique();
            $table->date('activity_date');
            $table->string('location');
            $table->string('partner')->nullable();
            $table->string('person_in_charge');
            $table->string('status', 20)->default('upcoming')->index();
            $table->string('category')->nullable();
            $table->longText('description');
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('community_services');
    }
};
