<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('facilities', function (Blueprint $table) {
            $table->string('code', 30)->nullable()->after('id');
            $table->string('status', 30)->default('ready')->after('description');
            $table->unsignedSmallInteger('capacity')->nullable()->after('status');

            $table->unique('code');
        });
    }

    public function down(): void
    {
        Schema::table('facilities', function (Blueprint $table) {
            $table->dropUnique(['code']);
            $table->dropColumn(['code', 'status', 'capacity']);
        });
    }
};
