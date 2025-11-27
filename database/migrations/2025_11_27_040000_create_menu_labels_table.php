<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMenuLabelsTable extends Migration
{
    public function up()
    {
        Schema::create('menu_labels', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique()->comment('Unique identifier for menu item');
            $table->string('default_name')->comment('Default menu label');
            $table->string('custom_name')->nullable()->comment('Custom menu label (optional)');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('menu_labels');
    }
}
