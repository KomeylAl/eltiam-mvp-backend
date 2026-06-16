<?php

namespace App\Domains\Therapists\Services;

use App\Domains\IdentityAccess\Models\User;
use App\Domains\Organizations\Data\AddOrganizationMemberData;
use App\Domains\Organizations\Models\Organization;
use App\Domains\Organizations\Services\OrganizationMemberService;
use App\Domains\Patients\Models\PatientProfile;
use App\Domains\Therapists\Data\CreateTherapistData;
use App\Domains\Therapists\Data\UpdateTherapistData;
use App\Domains\Therapists\Models\TherapistProfile;
use App\Shared\Enums\Role;
use App\Shared\Services\AbstractService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;

class TherapistService extends AbstractService
{
    public function __construct(
        private OrganizationMemberService $memberService,
    ) {}

    public function list(User $actor, int $perPage = 25): LengthAwarePaginator
    {
        $query = TherapistProfile::query()->with(['user', 'organization']);

        if ($actor->hasRole(Role::SuperAdmin->value)) {
            return $query->latest()->paginate($perPage);
        }

        if ($actor->hasRole(Role::OrganizationAdmin->value)) {
            return $query->latest()->paginate($perPage);
        }

        if ($actor->hasRole(Role::Therapist->value)) {
            return $query
                ->where('user_id', $actor->id)
                ->latest()
                ->paginate($perPage);
        }

        return $query->whereRaw('1 = 0')->paginate($perPage);
    }

    public function find(int $id): TherapistProfile
    {
        return TherapistProfile::query()
            ->with(['user', 'organization'])
            ->findOrFail($id);
    }

    public function create(CreateTherapistData $data): TherapistProfile
    {
        return $this->transaction(function () use ($data): TherapistProfile {
            $organization = Organization::query()->findOrFail($data->organizationId);

            if (TherapistProfile::withoutOrganizationScope()
                ->where('organization_id', $data->organizationId)
                ->whereHas('user', fn ($query) => $query->where('email', $data->email))
                ->exists()) {
                throw ValidationException::withMessages([
                    'email' => ['A therapist with this email already exists in the organization.'],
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
                'role_in_organization' => Role::Therapist->value,
            ]));

            return TherapistProfile::query()->create([
                'user_id' => $user->id,
                'organization_id' => $data->organizationId,
                'specialization' => $data->specialization,
                'license_number' => $data->licenseNumber,
                'biography' => $data->biography,
                'avatar' => $data->avatar,
                'is_active' => $data->isActive,
            ])->load(['user', 'organization']);
        });
    }

    public function update(TherapistProfile $therapist, UpdateTherapistData $data): TherapistProfile
    {
        $attributes = array_filter([
            'specialization' => $data->specialization,
            'license_number' => $data->licenseNumber,
            'biography' => $data->biography,
            'avatar' => $data->avatar,
            'is_active' => $data->isActive,
        ], fn (mixed $value): bool => $value !== null);

        if ($attributes !== []) {
            $therapist->update($attributes);
        }

        return $therapist->fresh(['user', 'organization']);
    }

    public function delete(TherapistProfile $therapist): void
    {
        $therapist->delete();
    }

    /**
     * @return Collection<int, PatientProfile>
     */
    public function listPatients(TherapistProfile $therapist): Collection
    {
        return PatientProfile::query()
            ->whereHas('assignments', fn ($query) => $query
                ->where('therapist_profile_id', $therapist->id)
                ->whereNull('revoked_at'))
            ->with('user')
            ->get();
    }
}
