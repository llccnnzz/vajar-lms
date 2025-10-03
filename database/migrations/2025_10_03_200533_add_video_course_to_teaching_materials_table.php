<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddVideoCourseToTeachingMaterialsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('teaching_materials', function (Blueprint $table) {
            $table->dropColumn('type');
        });

        Schema::table('teaching_materials', function (Blueprint $table) {
            $table->enum('type', ['file', 'image', 'video', 'audio', 'youtube', 'article', 'video_course'])->after('basic_competence_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('teaching_materials', function (Blueprint $table) {
            $table->dropColumn('type');
        });

        Schema::table('teaching_materials', function (Blueprint $table) {
            $table->enum('type', ['file', 'image', 'video', 'audio', 'youtube', 'article'])->after('basic_competence_id');
        });
    }
}
