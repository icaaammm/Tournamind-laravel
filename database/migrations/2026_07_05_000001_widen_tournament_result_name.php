<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('tournament_results')) {
            DB::statement('ALTER TABLE tournament_results MODIFY tournament_year VARCHAR(100) NULL');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('tournament_results')) {
            DB::statement('ALTER TABLE tournament_results MODIFY tournament_year VARCHAR(10) NULL');
        }
    }
};
