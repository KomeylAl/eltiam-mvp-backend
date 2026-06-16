<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patient_assessment_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->foreignId('patient_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('template_id')->constrained('assessment_templates')->cascadeOnDelete();
            $table->foreignId('assigned_by')->constrained('users')->cascadeOnDelete();
            $table->timestamp('assigned_at');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['patient_profile_id', 'is_active']);
            $table->index(['template_id', 'is_active']);
            $table->index(['organization_id', 'patient_profile_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_assessment_assignments');
    }
};
