<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['mcq','true_false','truefalse','short']);
            $table->text('question_text');
            $table->text('body')->nullable();
            $table->json('options')->nullable();
            $table->string('correct_answer')->nullable();
            $table->unsignedSmallInteger('marks')->default(1);
            $table->unsignedSmallInteger('score')->default(1);
            $table->unsignedInteger('order')->default(1);
            $table->timestamps();
            $table->index(['exam_id','order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
