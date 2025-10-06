<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMinimalMinutesToVideoCourseDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('video_course_details', function (Blueprint $table) {
            $table->integer('minimal_minutes')->nullable()->after('order_index')->comment('Minimal minutes required to complete the video (optional)');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('video_course_details', function (Blueprint $table) {
            $table->dropColumn('minimal_minutes');
        });
    }
}
