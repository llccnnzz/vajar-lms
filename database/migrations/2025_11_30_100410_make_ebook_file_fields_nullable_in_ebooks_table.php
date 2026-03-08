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
        Schema::table('ebooks', function (Blueprint $table) {
            $table->string('file_path')->nullable()->change();
            $table->string('file_format')->nullable()->change();
            $table->decimal('file_size', 10, 2)->nullable()->change();
            $table->string('author')->nullable()->change();
            $table->string('publisher')->nullable()->change();
            $table->integer('publication_year')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ebooks', function (Blueprint $table) {
            $table->string('file_path')->nullable(false)->change();
            $table->string('file_format')->nullable(false)->change();
            $table->decimal('file_size', 10, 2)->nullable(false)->change();
            $table->string('author')->nullable(false)->change();
            $table->string('publisher')->nullable(false)->change();
            $table->integer('publication_year')->nullable(false)->change();
        });
    }
}
