<?php

use App\Domains\AssessmentEngine\Http\Controllers\AssessmentOptionController;
use App\Domains\AssessmentEngine\Http\Controllers\AssessmentQuestionController;
use App\Domains\AssessmentEngine\Http\Controllers\AssessmentScheduleController;
use App\Domains\AssessmentEngine\Http\Controllers\AssessmentTemplateController;
use App\Domains\AssessmentEngine\Http\Controllers\MobileAssessmentController;
use App\Domains\AssessmentEngine\Http\Controllers\PatientAssessmentAssignmentController;
use App\Domains\IdentityAccess\Http\Controllers\AuthController;
use App\Domains\IdentityAccess\Http\Controllers\PermissionController;
use App\Domains\IdentityAccess\Http\Controllers\RoleController;
use App\Domains\IdentityAccess\Http\Controllers\UserController;
use App\Domains\Organizations\Http\Controllers\OrganizationController;
use App\Domains\Organizations\Http\Controllers\OrganizationMemberController;
use App\Domains\Organizations\Http\Controllers\OrganizationSettingsController;
use App\Domains\Organizations\Http\Controllers\SubscriptionController;
use App\Domains\Patients\Http\Controllers\ClinicalNoteController;
use App\Domains\Patients\Http\Controllers\EmergencyContactController;
use App\Domains\Patients\Http\Controllers\PatientAssignmentController;
use App\Domains\Patients\Http\Controllers\PatientController;
use App\Domains\Patients\Http\Controllers\PatientSelfEmergencyContactController;
use App\Domains\Therapists\Http\Controllers\TherapistController;
use App\Domains\Therapists\Http\Controllers\TherapistPatientController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::get('/health', function () {
        return response()->json([
            'data' => [
                'status' => 'ok',
                'service' => config('eltiam.name'),
            ],
        ]);
    })->name('api.v1.health');

    Route::post('auth/login', [AuthController::class, 'login'])->name('api.v1.auth.login');

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::post('auth/logout', [AuthController::class, 'logout'])->name('api.v1.auth.logout');
        Route::get('auth/me', [AuthController::class, 'me'])->name('api.v1.auth.me');

        Route::apiResource('users', UserController::class);
        Route::apiResource('roles', RoleController::class);
        Route::get('permissions', [PermissionController::class, 'index'])->name('api.v1.permissions.index');
        Route::get('permissions/{permission}', [PermissionController::class, 'show'])->name('api.v1.permissions.show');

        Route::apiResource('organizations', OrganizationController::class);

        Route::get('organizations/{organization}/members', [OrganizationMemberController::class, 'index'])
            ->name('api.v1.organizations.members.index');
        Route::post('organizations/{organization}/members', [OrganizationMemberController::class, 'store'])
            ->name('api.v1.organizations.members.store');
        Route::delete('organizations/{organization}/members/{user}', [OrganizationMemberController::class, 'destroy'])
            ->name('api.v1.organizations.members.destroy');

        Route::get('organizations/{organization}/settings', [OrganizationSettingsController::class, 'show'])
            ->name('api.v1.organizations.settings.show');
        Route::put('organizations/{organization}/settings', [OrganizationSettingsController::class, 'update'])
            ->name('api.v1.organizations.settings.update');

        Route::get('organizations/{organization}/subscription', [SubscriptionController::class, 'show'])
            ->name('api.v1.organizations.subscription.show');
        Route::put('organizations/{organization}/subscription', [SubscriptionController::class, 'update'])
            ->name('api.v1.organizations.subscription.update');

        Route::apiResource('therapists', TherapistController::class);
        Route::post('therapists/{therapist}/avatar', [TherapistController::class, 'uploadAvatar'])
            ->name('api.v1.therapists.avatar.upload');
        Route::get('therapists/{therapist}/patients', [TherapistPatientController::class, 'index'])
            ->name('api.v1.therapists.patients.index');

        Route::apiResource('patients', PatientController::class);
        Route::get('patients/{patient}/timeline', [PatientController::class, 'timeline'])
            ->name('api.v1.patients.timeline');
        Route::post('patients/{patient}/assign-therapist', [PatientAssignmentController::class, 'assign'])
            ->name('api.v1.patients.assign-therapist');
        Route::delete('patients/{patient}/assign-therapist/{therapist}', [PatientAssignmentController::class, 'unassign'])
            ->name('api.v1.patients.assign-therapist.destroy');
        Route::get('patients/{patient}/therapists', [PatientAssignmentController::class, 'therapists'])
            ->name('api.v1.patients.therapists.index');

        Route::get('patients/{patient}/notes', [ClinicalNoteController::class, 'index'])
            ->name('api.v1.patients.notes.index');
        Route::post('patients/{patient}/notes', [ClinicalNoteController::class, 'store'])
            ->name('api.v1.patients.notes.store');
        Route::put('notes/{note}', [ClinicalNoteController::class, 'update'])
            ->name('api.v1.notes.update');
        Route::delete('notes/{note}', [ClinicalNoteController::class, 'destroy'])
            ->name('api.v1.notes.destroy');

        Route::get('patients/{patient}/contacts', [EmergencyContactController::class, 'index'])
            ->name('api.v1.patients.contacts.index');
        Route::post('patients/{patient}/contacts', [EmergencyContactController::class, 'store'])
            ->name('api.v1.patients.contacts.store');
        Route::put('contacts/{contact}', [EmergencyContactController::class, 'update'])
            ->name('api.v1.contacts.update');
        Route::delete('contacts/{contact}', [EmergencyContactController::class, 'destroy'])
            ->name('api.v1.contacts.destroy');

        Route::prefix('me')->group(function (): void {
            Route::get('emergency-contacts', [PatientSelfEmergencyContactController::class, 'index'])
                ->name('api.v1.me.emergency-contacts.index');
            Route::post('emergency-contacts', [PatientSelfEmergencyContactController::class, 'store'])
                ->name('api.v1.me.emergency-contacts.store');
            Route::put('emergency-contacts/{contact}', [PatientSelfEmergencyContactController::class, 'update'])
                ->name('api.v1.me.emergency-contacts.update');
            Route::delete('emergency-contacts/{contact}', [PatientSelfEmergencyContactController::class, 'destroy'])
                ->name('api.v1.me.emergency-contacts.destroy');
        });

        Route::prefix('assessments')->group(function (): void {
            Route::get('templates', [AssessmentTemplateController::class, 'index'])
                ->name('api.v1.assessments.templates.index');
            Route::post('templates', [AssessmentTemplateController::class, 'store'])
                ->name('api.v1.assessments.templates.store');
            Route::get('templates/{template}', [AssessmentTemplateController::class, 'show'])
                ->name('api.v1.assessments.templates.show');
            Route::put('templates/{template}', [AssessmentTemplateController::class, 'update'])
                ->name('api.v1.assessments.templates.update');
            Route::delete('templates/{template}', [AssessmentTemplateController::class, 'destroy'])
                ->name('api.v1.assessments.templates.destroy');

            Route::post('templates/{template}/questions', [AssessmentQuestionController::class, 'store'])
                ->name('api.v1.assessments.templates.questions.store');

            Route::post('assign', [PatientAssessmentAssignmentController::class, 'assign'])
                ->name('api.v1.assessments.assign');

            Route::delete('assignments/{assignment}', [PatientAssessmentAssignmentController::class, 'destroy'])
                ->name('api.v1.assessments.assignments.destroy');
        });

        Route::put('questions/{question}', [AssessmentQuestionController::class, 'update'])
            ->name('api.v1.questions.update');
        Route::delete('questions/{question}', [AssessmentQuestionController::class, 'destroy'])
            ->name('api.v1.questions.destroy');

        Route::post('questions/{question}/options', [AssessmentOptionController::class, 'store'])
            ->name('api.v1.questions.options.store');
        Route::put('options/{option}', [AssessmentOptionController::class, 'update'])
            ->name('api.v1.options.update');
        Route::delete('options/{option}', [AssessmentOptionController::class, 'destroy'])
            ->name('api.v1.options.destroy');

        Route::post('templates/{template}/schedules', [AssessmentScheduleController::class, 'store'])
            ->name('api.v1.templates.schedules.store');
        Route::put('schedules/{schedule}', [AssessmentScheduleController::class, 'update'])
            ->name('api.v1.schedules.update');
        Route::delete('schedules/{schedule}', [AssessmentScheduleController::class, 'destroy'])
            ->name('api.v1.schedules.destroy');

        Route::get('patients/{patient}/assessments', [PatientAssessmentAssignmentController::class, 'index'])
            ->name('api.v1.patients.assessments.index');

        Route::prefix('mobile/assessments')->group(function (): void {
            Route::get('current', [MobileAssessmentController::class, 'current'])
                ->name('api.v1.mobile.assessments.current');
            Route::post('submit', [MobileAssessmentController::class, 'submit'])
                ->name('api.v1.mobile.assessments.submit');
        });
    });
});
