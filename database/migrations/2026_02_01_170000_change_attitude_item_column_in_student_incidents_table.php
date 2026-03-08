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
        if (config('database.default') === 'pgsql') {
            DB::statement("ALTER TABLE student_incidents DROP CONSTRAINT IF EXISTS student_incidents_attitude_item_check");
            DB::statement("ALTER TABLE student_incidents ALTER COLUMN attitude_item TYPE VARCHAR(255)");
        } else {
            DB::statement("ALTER TABLE `student_incidents` MODIFY `attitude_item` VARCHAR(255) NOT NULL");
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Revert back to enum (note: this may fail if data contains multiple values)
        if (config('database.default') === 'pgsql') {
            DB::statement("ALTER TABLE student_incidents ALTER COLUMN attitude_item TYPE VARCHAR(255)");
            DB::statement("ALTER TABLE student_incidents ADD CONSTRAINT student_incidents_attitude_item_check CHECK (attitude_item IN ('responsibility','honest','mutual_cooperation','self_confident','discipline'))");
        } else {
            DB::statement("ALTER TABLE `student_incidents` MODIFY `attitude_item` ENUM('responsibility','honest','mutual_cooperation','self_confident','discipline') NOT NULL");
        }
    }
}
