<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class UpdateBookLoansStatusEnum extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (config('database.default') === 'pgsql') {
            // PostgreSQL: drop old check constraint, alter type, add new check
            DB::statement("ALTER TABLE book_loans DROP CONSTRAINT IF EXISTS book_loans_status_check");
            DB::statement("ALTER TABLE book_loans ALTER COLUMN status TYPE VARCHAR(255)");
            DB::statement("ALTER TABLE book_loans ADD CONSTRAINT book_loans_status_check CHECK (status IN ('pending', 'approved', 'borrowed', 'returned', 'overdue', 'rejected'))");
            DB::statement("ALTER TABLE book_loans ALTER COLUMN status SET DEFAULT 'pending'");
        } else {
            DB::statement("ALTER TABLE book_loans MODIFY COLUMN status ENUM('pending', 'approved', 'borrowed', 'returned', 'overdue', 'rejected') DEFAULT 'pending'");
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (config('database.default') === 'pgsql') {
            DB::statement("ALTER TABLE book_loans DROP CONSTRAINT IF EXISTS book_loans_status_check");
            DB::statement("ALTER TABLE book_loans ALTER COLUMN status TYPE VARCHAR(255)");
            DB::statement("ALTER TABLE book_loans ADD CONSTRAINT book_loans_status_check CHECK (status IN ('borrowed', 'returned', 'overdue'))");
            DB::statement("ALTER TABLE book_loans ALTER COLUMN status SET DEFAULT 'borrowed'");
        } else {
            DB::statement("ALTER TABLE book_loans MODIFY COLUMN status ENUM('borrowed', 'returned', 'overdue') DEFAULT 'borrowed'");
        }
    }
}
