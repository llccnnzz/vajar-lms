<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSkillAssessmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('skill_assessments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('assignment_id');
            $table->unsignedBigInteger('student_id');
            $table->enum('attachment_type', ['file', 'link']);
            $table->string('attachment');
            $table->tinyText('comment')->nullable();
            $table->double('grade');
            $table->double('point')->nullable();
            $table->double('score')->nullable();
            $table->double('rating')->nullable();
            $table->double('task')->nullable();
            $table->double('feedback')->nullable();
            $table->double('process')->nullable();
            $table->double('rhetoric')->nullable();
            $table->tinyText('description')->nullable();
            $table->timestamps();
            $table->foreign('assignment_id')->references('id')->on('assignments')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('student_id')->references('id')->on('students')->onUpdate('cascade')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('skill_assessments');
    }
}
