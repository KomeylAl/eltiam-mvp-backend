<?php

use App\Domains\IdentityAccess\Models\User;
use App\Shared\Context\OrganizationContext;
use App\Shared\Enums\Role;
use App\Shared\Models\OrganizationScopedModel;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\Support\InteractsWithIdentityAccess;
use Tests\Support\InteractsWithOrganizations;

uses(InteractsWithIdentityAccess::class, InteractsWithOrganizations::class);

beforeEach(function (): void {
    $this->seedIdentityAccess();

    Schema::dropIfExists('tenant_scope_probes');

    Schema::create('tenant_scope_probes', function (Blueprint $table): void {
        $table->id();
        $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
        $table->string('label');
        $table->timestamps();
    });
});

afterEach(function (): void {
    Schema::dropIfExists('tenant_scope_probes');
});

it('scopes tenant models to the resolved organization context', function (): void {
    $owner = User::factory()->create();
    $organization = $this->createOrganizationForUser($owner);
    $otherOrganization = $this->createOrganizationForUser($owner, [
        'name' => 'Other Organization',
        'slug' => 'other-org-'.fake()->unique()->numerify('####'),
    ]);

    TenantScopeProbe::query()->create([
        'organization_id' => $organization->id,
        'label' => 'visible',
    ]);

    TenantScopeProbe::query()->create([
        'organization_id' => $otherOrganization->id,
        'label' => 'hidden',
    ]);

    $context = app(OrganizationContext::class);
    $context->setStrictTenantScope(true);
    $context->setOrganizationId($organization->id);

    $labels = TenantScopeProbe::query()->pluck('label')->all();

    expect($labels)->toBe(['visible']);
});

it('auto assigns organization_id from context on create', function (): void {
    $owner = User::factory()->create();
    $organization = $this->createOrganizationForUser($owner);

    $context = app(OrganizationContext::class);
    $context->setOrganizationId($organization->id);

    $probe = TenantScopeProbe::query()->create(['label' => 'assigned']);

    expect($probe->organization_id)->toBe($organization->id);
});

it('resolves organization context from header for tenant users', function (): void {
    $owner = User::factory()->create();
    $organization = $this->createOrganizationForUser($owner);
    $user = $this->actingAsOrganizationAdmin($organization);

    TenantScopeProbe::query()->create([
        'organization_id' => $organization->id,
        'label' => 'scoped',
    ]);

    $response = $this->withHeader('X-Organization-Id', (string) $organization->id)
        ->getJson('/api/v1/auth/me');

    $response->assertOk();

    expect(app(OrganizationContext::class)->getOrganizationId())->toBe($organization->id);
    expect($user->fresh()->hasRole(Role::OrganizationAdmin->value))->toBeTrue();
});

it('denies access when organization header is not authorized', function (): void {
    $owner = User::factory()->create();
    $organization = $this->createOrganizationForUser($owner);
    $otherOrganization = $this->createOrganizationForUser($owner, [
        'name' => 'Foreign Organization',
        'slug' => 'foreign-org-'.fake()->unique()->numerify('####'),
    ]);

    $this->actingAsOrganizationAdmin($organization);

    $this->withHeader('X-Organization-Id', (string) $otherOrganization->id)
        ->getJson('/api/v1/auth/me')
        ->assertForbidden();
});

class TenantScopeProbe extends OrganizationScopedModel
{
    protected $table = 'tenant_scope_probes';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'organization_id',
        'label',
    ];
}
