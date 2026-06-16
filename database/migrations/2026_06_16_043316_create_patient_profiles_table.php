<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patient_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->foreignId('therapist_id')->nullable()->constrained('therapist_profiles')->nullOnDelete();
            $table->string('national_id')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('gender')->nullable();
            $table->string('emergency_status')->default('stable');
            $table->boolean('onboarding_completed')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['user_id', 'organization_id']);
            $table->index(['organization_id', 'therapist_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_profiles');
    }
};
