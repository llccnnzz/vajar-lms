<?php

use Illuminate\Database\Migrations\Migration;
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
        // Use raw SQL to modify the enum column
        DB::statement("ALTER TABLE book_loans MODIFY COLUMN status ENUM('pending', 'approved', 'borrowed', 'returned', 'overdue', 'rejected') DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Revert the enum column back to original
        DB::statement("ALTER TABLE book_loans MODIFY COLUMN status ENUM('borrowed', 'returned', 'overdue') DEFAULT 'borrowed'");
    }
}
