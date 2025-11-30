<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class MakeEbookFileFieldsNullableInEbooksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Use raw SQL to alter columns to nullable (no doctrine/dbal needed)
        DB::statement('ALTER TABLE ebooks MODIFY file_path VARCHAR(255) NULL');
        DB::statement('ALTER TABLE ebooks MODIFY file_format VARCHAR(255) NULL');
        DB::statement('ALTER TABLE ebooks MODIFY file_size DECIMAL(10,2) NULL');
        DB::statement('ALTER TABLE ebooks MODIFY author VARCHAR(255) NULL');
        DB::statement('ALTER TABLE ebooks MODIFY publisher VARCHAR(255) NULL');
        DB::statement('ALTER TABLE ebooks MODIFY publication_year YEAR NULL');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Revert to NOT NULL
        DB::statement('ALTER TABLE ebooks MODIFY file_path VARCHAR(255) NOT NULL');
        DB::statement('ALTER TABLE ebooks MODIFY file_format VARCHAR(255) NOT NULL');
        DB::statement('ALTER TABLE ebooks MODIFY file_size DECIMAL(10,2) NOT NULL');
        DB::statement('ALTER TABLE ebooks MODIFY author VARCHAR(255) NOT NULL');
        DB::statement('ALTER TABLE ebooks MODIFY publisher VARCHAR(255) NOT NULL');
        DB::statement('ALTER TABLE ebooks MODIFY publication_year YEAR NOT NULL');
    }
}
