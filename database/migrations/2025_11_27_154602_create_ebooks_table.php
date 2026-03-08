<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEbooksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ebooks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ebook_category_id')->constrained()->onDelete('cascade');
            $table->string('isbn')->nullable();
            $table->string('title');
            $table->string('author');
            $table->string('publisher');
            $table->integer('publication_year')->nullable();
            $table->string('cover_image')->nullable();
            $table->text('description')->nullable();
            $table->string('file_path'); // Path to ebook file in storage
            $table->string('file_format'); // pdf, epub, mobi
            $table->decimal('file_size', 10, 2); // MB
            $table->integer('total_pages')->nullable();
            $table->softDeletes();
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
        Schema::dropIfExists('ebooks');
    }
}
