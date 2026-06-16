<?php

namespace App\Domains\AssessmentEngine\Http\Controllers;

use App\Domains\AssessmentEngine\Data\CreateAssessmentTemplateData;
use App\Domains\AssessmentEngine\Data\UpdateAssessmentTemplateData;
use App\Domains\AssessmentEngine\Http\Requests\StoreAssessmentTemplateRequest;
use App\Domains\AssessmentEngine\Http\Requests\UpdateAssessmentTemplateRequest;
use App\Domains\AssessmentEngine\Http\Resources\AssessmentTemplateResource;
use App\Domains\AssessmentEngine\Models\AssessmentTemplate;
use App\Domains\AssessmentEngine\Services\AssessmentTemplateService;
use App\Domains\IdentityAccess\Models\User;
use App\Domains\Therapists\Services\TherapistAssignmentQueryService;
use App\Shared\Context\OrganizationContext;
use App\Shared\Enums\Role;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AssessmentTemplateController extends AssessmentsController
{
    public function __construct(
        private AssessmentTemplateService $templateService,
        private TherapistAssignmentQueryService $therapistQueryService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', AssessmentTemplate::class);

        /** @var User $user */
        $user = $request->user();
        $perPage = min(
            (int) $request->query('per_page', config('eltiam.api.default_per_page', 25)),
            config('eltiam.api.max_per_page', 100),
        );

        $templates = $this->templateService->list($user, $perPage);

        return $this->success(
            AssessmentTemplateResource::collection($templates->items())->resolve(),
            'Assessment templates retrieved successfully',
            200,
            [
                'current_page' => $templates->currentPage(),
                'last_page' => $templates->lastPage(),
                'per_page' => $templates->perPage(),
                'total' => $templates->total(),
            ],
        );
    }

    public function show(AssessmentTemplate $template): JsonResponse
    {
        $this->authorize('view', $template);

        $template = $this->templateService->find($template->id);

        return $this->success(
            AssessmentTemplateResource::make($template)->resolve(),
            'Assessment template retrieved successfully',
        );
    }

    public function store(StoreAssessmentTemplateRequest $request): JsonResponse
    {
        $this->authorize('create', AssessmentTemplate::class);

        /** @var User $user */
        $user = $request->user();
        $organizationId = (int) ($request->validated('organization_id') ?? app(OrganizationContext::class)->getOrganizationId());

        $therapistProfileId = $request->validated('therapist_profile_id');

        if ($therapistProfileId === null) {
            if ($user->hasRole(Role::Therapist->value)) {
                $therapistProfile = $this->therapistQueryService->findTherapistProfileForUser($user, $organizationId);
                abort_if($therapistProfile === null, 422, 'Therapist profile not found.');
                $therapistProfileId = $therapistProfile->id;
            } else {
                abort(422, 'therapist_profile_id is required.');
            }
        }

        $payload = array_merge($request->validated(), [
            'organization_id' => $organizationId,
            'therapist_profile_id' => (int) $therapistProfileId,
        ]);

        $template = $this->templateService->create(CreateAssessmentTemplateData::fromArray($payload));

        return $this->success(
            AssessmentTemplateResource::make($template)->resolve(),
            'Assessment template created successfully',
            201,
        );
    }

    public function update(UpdateAssessmentTemplateRequest $request, AssessmentTemplate $template): JsonResponse
    {
        $this->authorize('update', $template);

        $template = $this->templateService->update(
            $template,
            UpdateAssessmentTemplateData::fromArray($request->validated()),
        );

        return $this->success(
            AssessmentTemplateResource::make($template)->resolve(),
            'Assessment template updated successfully',
        );
    }

    public function destroy(AssessmentTemplate $template): JsonResponse
    {
        $this->authorize('delete', $template);

        $this->templateService->delete($template);

        return $this->success(null, 'Assessment template deleted successfully');
    }
}
