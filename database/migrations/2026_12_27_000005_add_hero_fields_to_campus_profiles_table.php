<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('campus_profiles', function (Blueprint $table): void {
            $table->string('hero_badge', 180)->default('Terakreditasi Baik Sekali • PMB 2026/2027');
            $table->string('hero_title', 220)->default('Mencetak Bidan Profesional, Hangat, dan Berintegritas');
            $table->text('hero_description')->nullable();
            $table->string('hero_primary_label', 120)->default('Jelajahi Program D-III');
            $table->string('hero_secondary_label', 120)->default('Lihat Pengabdian Masyarakat');
            $table->string('hero_image')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('campus_profiles', function (Blueprint $table): void {
            $table->dropColumn([
                'hero_badge',
                'hero_title',
                'hero_description',
                'hero_primary_label',
                'hero_secondary_label',
                'hero_image',
            ]);
        });
    }
};
