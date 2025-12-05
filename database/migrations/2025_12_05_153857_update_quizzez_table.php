<?php

use App\Models\Quiz;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateQuizzezTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropIndex(['course_id', 'quiz_type']);
            $table->dropColumn('quiz_type');
        });
        
        Schema::table('quizzes', function (Blueprint $table) {
            $table->string('quiz_type', )->default('regular')->after('title')->nullable();
        });

        foreach (Quiz::all() as $quiz) {
            $quiz->quiz_type = 'regular';
            $quiz->save();
        }

        Schema::table('quizzes', function (Blueprint $table) {
            $table->index(['course_id', 'quiz_type']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
    */
    public function down()
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropIndex(['course_id', 'quiz_type']);
            $table->dropColumn('quiz_type');
        });
    }
}
