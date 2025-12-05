<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateUidColumnToStudentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropUnique('students_uid_unique');
            $table->string('uid')->unique()->nullable()->change();
        });
    }
    
    /**
     * Reverse the migrations.
    *
    * @return void
    */
    public function down()
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropUnique('students_uid_unique');
            $table->string('uid')->unique()->nullable()->change();
        });
    }
}
