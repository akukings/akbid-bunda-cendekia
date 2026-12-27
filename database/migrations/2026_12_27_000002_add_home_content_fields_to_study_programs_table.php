<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('study_programs', function (Blueprint $table) {
            $table->string('program_label')->nullable()->default('Program Unggulan')->after('description');
            $table->string('head_label')->nullable()->default('Ketua Program Studi')->after('program_label');
            $table->string('courses_title')->nullable()->default('Mata Kuliah Inti')->after('head_label');
            $table->string('stat_1_value')->nullable()->default('6 Sem')->after('courses_title');
            $table->string('stat_1_label')->nullable()->default('Masa Studi Efektif')->after('stat_1_value');
            $table->string('stat_2_value')->nullable()->default('60%')->after('stat_1_label');
            $table->string('stat_2_label')->nullable()->default('Porsi Praktik Klinik')->after('stat_2_value');
            $table->string('stat_3_value')->nullable()->default('98,4%')->after('stat_2_label');
            $table->string('stat_3_label')->nullable()->default('Kelulusan UKOM')->after('stat_3_value');
            $table->string('stat_4_value')->nullable()->default('24+')->after('stat_3_label');
            $table->string('stat_4_label')->nullable()->default('Mitra RS & Puskesmas')->after('stat_4_value');
        });
    }

    public function down(): void
    {
        Schema::table('study_programs', function (Blueprint $table) {
            $table->dropColumn([
                'program_label',
                'head_label',
                'courses_title',
                'stat_1_value',
                'stat_1_label',
                'stat_2_value',
                'stat_2_label',
                'stat_3_value',
                'stat_3_label',
                'stat_4_value',
                'stat_4_label',
            ]);
        });
    }
};
