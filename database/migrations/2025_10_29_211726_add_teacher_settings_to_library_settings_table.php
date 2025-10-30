<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTeacherSettingsToLibrarySettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('library_settings', function (Blueprint $table) {
            $table->integer('max_books_per_teacher')->default(5)->after('max_books_per_student');
            $table->integer('teacher_loan_duration_days')->default(14)->after('loan_duration_days');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('library_settings', function (Blueprint $table) {
            $table->dropColumn(['max_books_per_teacher', 'teacher_loan_duration_days']);
        });
    }
}
