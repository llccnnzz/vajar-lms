<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class MakeStudentIdNullableInBookLoansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('book_loans', function (Blueprint $table) {
            $table->foreignId('student_id')->nullable()->change();
        });
        
        // Add constraint to ensure at least one of student_id or teacher_id is not null
        DB::statement('ALTER TABLE book_loans ADD CONSTRAINT check_borrower CHECK (student_id IS NOT NULL OR teacher_id IS NOT NULL)');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Drop the constraint first
        DB::statement('ALTER TABLE book_loans DROP CONSTRAINT check_borrower');
        
        Schema::table('book_loans', function (Blueprint $table) {
            $table->foreignId('student_id')->nullable(false)->change();
        });
    }
}
