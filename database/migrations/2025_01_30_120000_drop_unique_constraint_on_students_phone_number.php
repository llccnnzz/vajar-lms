<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Check if the index exists before trying to drop it (cross-database compatible)
        $indexName = 'students_phone_number_unique';
        $indexExists = false;

        if (config('database.default') === 'pgsql') {
            $result = DB::select("SELECT 1 FROM pg_indexes WHERE tablename = 'students' AND indexname = ?", [$indexName]);
            $indexExists = !empty($result);
        } else {
            $result = DB::select("SHOW INDEX FROM students WHERE Key_name = ?", [$indexName]);
            $indexExists = !empty($result);
        }

        if ($indexExists) {
            Schema::table('students', function (Blueprint $table) {
                // Drop unique constraint on phone_number to allow duplicate parent phone numbers
                $table->dropUnique(['phone_number']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Check if the index doesn't exist before trying to add it (cross-database compatible)
        $indexName = 'students_phone_number_unique';
        $indexExists = false;

        if (config('database.default') === 'pgsql') {
            $result = DB::select("SELECT 1 FROM pg_indexes WHERE tablename = 'students' AND indexname = ?", [$indexName]);
            $indexExists = !empty($result);
        } else {
            $result = DB::select("SHOW INDEX FROM students WHERE Key_name = ?", [$indexName]);
            $indexExists = !empty($result);
        }

        if (empty($indexExists)) {
            Schema::table('students', function (Blueprint $table) {
                // Restore unique constraint
                $table->unique('phone_number');
            });
        }
    }
};
