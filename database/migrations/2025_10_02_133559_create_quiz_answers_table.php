<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuizAnswersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('quiz_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attempt_id')->constrained('quiz_attempts')->onDelete('cascade');
            $table->foreignId('question_id')->constrained('quiz_questions')->onDelete('cascade');
            $table->text('answer_text')->nullable();
            $table->string('answer_image')->nullable();
            $table->foreignId('selected_option_id')->nullable()->constrained('quiz_question_options')->onDelete('set null');
            $table->json('selected_option_ids')->nullable(); // For multiple_select questions
            $table->decimal('points_earned', 5, 2)->default(0.00);
            $table->boolean('is_correct')->default(false);
            $table->timestamps();

            $table->index(['attempt_id', 'question_id']);
            $table->index(['question_id', 'is_correct']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('quiz_answers');
    }
}
