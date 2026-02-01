<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class ChangeAttitudeItemColumnInStudentIncidentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Change attitude_item from enum to string(255) to support multiple values
        DB::statement("ALTER TABLE `student_incidents` MODIFY `attitude_item` VARCHAR(255) NOT NULL");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Revert back to enum (note: this may fail if data contains multiple values)
        DB::statement("ALTER TABLE `student_incidents` MODIFY `attitude_item` ENUM('responsibility','honest','mutual_cooperation','self_confident','discipline') NOT NULL");
    }
}
