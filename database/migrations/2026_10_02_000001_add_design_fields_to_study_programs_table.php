<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('study_programs', function (Blueprint $table) {
            $table->string('accreditation')->nullable()->after('level');
            $table->string('head_name')->nullable()->after('accreditation');
            $table->string('study_load', 100)->nullable()->after('head_name');
            $table->unsignedInteger('student_count')->nullable()->after('study_load');
        });
    }

    public function down(): void
    {
        Schema::table('study_programs', function (Blueprint $table) {
            $table->dropColumn(['accreditation', 'head_name', 'study_load', 'student_count']);
        });
    }
};
