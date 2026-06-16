<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessment_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->foreignId('session_id')->constrained('assessment_sessions')->cascadeOnDelete();
            $table->foreignId('question_id')->constrained('assessment_questions')->cascadeOnDelete();
            $table->foreignId('option_id')->nullable()->constrained('assessment_options')->nullOnDelete();
            $table->text('answer_text')->nullable();
            $table->decimal('answer_number', 12, 4)->nullable();
            $table->unsignedInteger('risk_score')->default(0);
            $table->timestamps();

            $table->index(['session_id', 'question_id']);
            $table->index(['organization_id', 'session_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessment_answers');
    }
};
