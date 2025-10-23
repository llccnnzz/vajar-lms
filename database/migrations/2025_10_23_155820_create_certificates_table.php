<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCertificatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('teaching_material_id');
            $table->string('certificate_number')->unique();
            $table->string('student_name');
            $table->string('teaching_material_name');
            $table->date('completion_date');
            $table->timestamps();

            $table->foreign('student_id')->references('id')->on('students')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('teaching_material_id')->references('id')->on('teaching_materials')->onUpdate('cascade')->onDelete('cascade');

            // Unique constraint: one certificate per student per teaching material
            $table->unique(['student_id', 'teaching_material_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('certificates');
    }
}
