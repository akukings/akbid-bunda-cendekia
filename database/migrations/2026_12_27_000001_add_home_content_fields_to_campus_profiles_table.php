<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('campus_profiles', function (Blueprint $table) {
            $table->string('director_photo')->nullable()->after('director_name');
            $table->string('greeting_label')->default('Sambutan Direktur Akademi')->after('director_photo');
            $table->string('greeting_title')->default('Mendidik dengan Ilmu, Melayani dengan Ketulusan Hati')->after('greeting_label');
            $table->text('greeting_extra')->nullable()->after('greeting');
            $table->string('director_role')->default('Direktur Akademi Kebidanan Bunda Cendekia')->after('director_name');
            $table->text('vision_summary')->nullable()->after('vision');
            $table->string('mission_title')->default('Empat Pilar Penyelenggaraan Pendidikan')->after('vision_summary');
            $table->string('office_hours')->default('Senin–Jumat, 08.00–16.00 WIB')->after('email');
        });
    }

    public function down(): void
    {
        Schema::table('campus_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'director_photo',
                'greeting_label',
                'greeting_title',
                'greeting_extra',
                'director_role',
                'vision_summary',
                'mission_title',
                'office_hours',
            ]);
        });
    }
};
