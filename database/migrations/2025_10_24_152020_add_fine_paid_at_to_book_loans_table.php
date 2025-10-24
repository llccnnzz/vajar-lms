<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFinePaidAtToBookLoansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('book_loans', function (Blueprint $table) {
            $table->timestamp('fine_paid_at')->nullable()->after('fine_amount');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('book_loans', function (Blueprint $table) {
            $table->dropColumn('fine_paid_at');
        });
    }
}
