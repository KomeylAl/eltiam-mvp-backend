<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessment_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->foreignId('question_id')->constrained('assessment_questions')->cascadeOnDelete();
            $table->string('label');
            $table->string('value');
            $table->unsignedInteger('display_order')->default(0);
            $table->unsignedInteger('risk_score')->default(0);
            $table->timestamps();

            $table->index(['question_id', 'display_order']);
            $table->index(['organization_id', 'question_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessment_options');
    }
};
