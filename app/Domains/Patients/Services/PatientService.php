<?php

namespace App\Domains\Patients\Services;

use App\Domains\IdentityAccess\Models\User;
use App\Domains\Organizations\Data\AddOrganizationMemberData;
use App\Domains\Organizations\Models\Organization;
use App\Domains\Organizations\Services\OrganizationMemberService;
use App\Domains\Patients\Data\CreatePatientData;
use App\Domains\Patients\Data\UpdatePatientData;
use App\Domains\Patients\Models\PatientProfile;
use App\Domains\Therapists\Services\TherapistAssignmentQueryService;
use App\Shared\Context\OrganizationContext;
use App\Shared\Enums\Role;
use App\Shared\Services\AbstractService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Validation\ValidationException;

class PatientService extends AbstractService
{
    public function __construct(
        private OrganizationMemberService $memberService,
        private TherapistAssignmentQueryService $assignmentQueryService,
    ) {}

    public function list(User $actor, int $perPage = 25): LengthAwarePaginator
    {
        $query = PatientProfile::query()->with(['user', 'primaryTherapist.user']);

        if ($actor->hasRole(Role::SuperAdmin->value) || $actor->hasRole(Role::OrganizationAdmin->value)) {
            return $query->latest()->paginate($perPage);
        }

        if ($actor->hasRole(Role::Therapist->value)) {
            $therapistProfile = $this->assignmentQueryService->findTherapistProfileForUser($actor);

            if ($therapistProfile === null) {
                return $query->whereRaw('1 = 0')->paginate($perPage);
            }

            return $query
                ->whereHas('assignments', fn ($assignmentQuery) => $assignmentQuery
                    ->where('therapist_profile_id', $therapistProfile->id)
                    ->whereNull('revoked_at'))
                ->latest()
                ->paginate($perPage);
        }

        if ($actor->hasRole(Role::Patient->value)) {
            return $query
                ->where('user_id', $actor->id)
                ->latest()
                ->paginate($perPage);
        }

        return $query->whereRaw('1 = 0')->paginate($perPage);
    }

    public function find(int $id): PatientProfile
    {
        return PatientProfile::query()
            ->with(['user', 'primaryTherapist.user', 'therapists.user', 'emergencyContacts'])
            ->findOrFail($id);
    }

    public function resolveOwnProfile(User $user): PatientProfile
    {
        $query = PatientProfile::query()->where('user_id', $user->id);

        $organizationId = app(OrganizationContext::class)->getOrganizationId();

        if ($organizationId !== null) {
            $query->where('organization_id', $organizationId);
        }

        return $query->firstOrFail();
    }

    public function create(CreatePatientData $data): PatientProfile
    {
        return $this->transaction(function () use ($data): PatientProfile {
            $organization = Organization::query()->findOrFail($data->organizationId);

            if (PatientProfile::withoutOrganizationScope()
                ->where('organization_id', $data->organizationId)
                ->whereHas('user', fn ($query) => $query->where('email', $data->email))
                ->exists()) {
                throw ValidationException::withMessages([
                    'email' => ['A patient with this email already exists in the organization.'],
                ]);
            }

            $user = User::query()->create([
                'first_name' => $data->firstName,
                'last_name' => $data->lastName,
                'email' => $data->email,
                'phone' => $data->phone,
                'password' => $data->password,
                'is_active' => true,
            ]);

            $this->memberService->add($organization, AddOrganizationMemberData::fromArray([
                'user_id' => $user->id,
                'role_in_organization' => Role::Patient->value,
            ]));

            return PatientProfile::query()->create([
                'user_id' => $user->id,
                'organization_id' => $data->organizationId,
                'national_id' => $data->nationalId,
                'birth_date' => $data->birthDate,
                'gender' => $data->gender,
                'emergency_status' => $data->emergencyStatus,
                'onboarding_completed' => $data->onboardingCompleted,
            ])->load(['user', 'organization']);
        });
    }

    public function update(PatientProfile $patient, UpdatePatientData $data): PatientProfile
    {
        $attributes = array_filter([
            'national_id' => $data->nationalId,
            'birth_date' => $data->birthDate,
            'gender' => $data->gender,
            'emergency_status' => $data->emergencyStatus,
            'onboarding_completed' => $data->onboardingCompleted,
            'therapist_id' => $data->therapistId,
        ], fn (mixed $value): bool => $value !== null);

        if ($attributes !== []) {
            $patient->update($attributes);
        }

        return $patient->fresh(['user', 'primaryTherapist.user', 'emergencyContacts']);
    }

    public function delete(PatientProfile $patient): void
    {
        $patient->delete();
    }
}
