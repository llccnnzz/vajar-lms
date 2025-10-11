<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLibrarySettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('library_settings', function (Blueprint $table) {
            $table->id();
            $table->integer('loan_duration_days')->default(7);
            $table->integer('max_books_per_student')->default(3);
            $table->integer('max_extensions')->default(1);
            $table->decimal('fine_per_day', 10, 2)->default(1000);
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
        Schema::dropIfExists('library_settings');
    }
}
