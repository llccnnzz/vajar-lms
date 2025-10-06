<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RecreateVideoCourseProgressTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Drop old table
        Schema::dropIfExists('video_course_progress');

        // Create new simplified table
        Schema::create('video_course_progress', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('video_course_detail_id');
            $table->unsignedBigInteger('teaching_material_id');
            $table->boolean('is_watched')->default(false);
            $table->timestamp('watched_at')->nullable();
            $table->timestamps();

            $table->foreign('student_id')->references('id')->on('students')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('video_course_detail_id')->references('id')->on('video_course_details')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('teaching_material_id')->references('id')->on('teaching_materials')->onUpdate('cascade')->onDelete('cascade');

            $table->unique(['student_id', 'video_course_detail_id'], 'unique_student_video_watch');
            $table->index(['student_id', 'teaching_material_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('video_course_progress');

        // Restore old table structure
        Schema::create('video_course_progress', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('video_course_detail_id');
            $table->unsignedBigInteger('teaching_material_id');
            $table->boolean('is_completed')->default(false);
            $table->integer('time_watched_seconds')->default(0);
            $table->integer('total_duration_seconds')->nullable();
            $table->decimal('progress_percentage', 5, 2)->default(0.00);
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('last_watched_at')->nullable();
            $table->timestamps();

            $table->foreign('student_id')->references('id')->on('students')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('video_course_detail_id')->references('id')->on('video_course_details')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('teaching_material_id')->references('id')->on('teaching_materials')->onUpdate('cascade')->onDelete('cascade');

            $table->unique(['student_id', 'video_course_detail_id'], 'unique_student_video_progress');
            $table->index(['student_id', 'teaching_material_id']);
        });
    }
}

