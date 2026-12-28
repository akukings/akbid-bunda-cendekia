<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        $tables = DB::select("SELECT tablename FROM pg_tables WHERE schemaname = 'public'");

        foreach ($tables as $table) {
            $name = str_replace('"', '""', $table->tablename);
            DB::statement("ALTER TABLE public.\"{$name}\" ENABLE ROW LEVEL SECURITY");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        $tables = DB::select("SELECT tablename FROM pg_tables WHERE schemaname = 'public'");

        foreach ($tables as $table) {
            $name = str_replace('"', '""', $table->tablename);
            DB::statement("ALTER TABLE public.\"{$name}\" DISABLE ROW LEVEL SECURITY");
        }
    }
};
