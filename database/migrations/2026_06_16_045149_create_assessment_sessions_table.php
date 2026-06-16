<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessment_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->foreignId('patient_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('template_id')->constrained('assessment_templates')->cascadeOnDelete();
            $table->foreignId('schedule_id')->nullable()->constrained('assessment_schedules')->nullOnDelete();
            $table->foreignId('patient_assessment_assignment_id')->nullable()->constrained('patient_assessment_assignments')->nullOnDelete();
            $table->date('session_date');
            $table->timestamp('submitted_at')->nullable();
            $table->string('completion_status');
            $table->unsignedInteger('total_risk_score')->default(0);
            $table->timestamps();

            $table->index(['patient_profile_id', 'session_date']);
            $table->index(['template_id', 'completion_status']);
            $table->index(['organization_id', 'patient_profile_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessment_sessions');
    }
};
