<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEbookSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ebook_settings', function (Blueprint $table) {
            $table->id();
            $table->integer('student_access_duration_days')->default(7); // 7 days for students
            $table->integer('teacher_access_duration_days')->default(30); // 30 days for teachers
            $table->integer('max_ebooks_per_student')->default(5); // Max 5 ebooks
            $table->integer('max_ebooks_per_teacher')->default(10); // Max 10 ebooks
            $table->decimal('max_file_size_mb', 10, 2)->default(50.00); // 50 MB max file size
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ebook_settings');
    }
}
