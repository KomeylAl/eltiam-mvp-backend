# Eltiam — Development Rules

Practical conventions for all backend development. Follow existing patterns in each domain before introducing new ones.

## Folder Structure

```
app/
├── Domains/
│   └── {DomainName}/
│       ├── Actions/           # Single-purpose command objects
│       ├── Data/              # DTOs, value objects, enums
│       ├── Events/
│       ├── Http/
│       │   ├── Controllers/
│       │   ├── Requests/      # Form request validation
│       │   └── Resources/     # API resources
│       ├── Models/
│       ├── Policies/
│       ├── Services/          # Orchestration and domain logic
│       └── {DomainName}ServiceProvider.php  (when needed)
├── Shared/
│   ├── Concerns/              # Traits (e.g. BelongsToOrganization)
│   ├── Enums/
│   └── Middleware/
├── Http/
│   └── Middleware/            # Global middleware only
└── Providers/

routes/
└── api.php                    # Versioned API routes

tests/
├── Feature/
│   └── Domains/
│       └── {DomainName}/
└── Unit/
    └── Domains/
        └── {DomainName}/
```

**Rules:**
- Domain code lives under `app/Domains/{DomainName}/`—not scattered in generic `app/Http`.
- Cross-domain imports are forbidden at the model level; use services or events.
- Register domain routes in `routes/api.php` grouped by version and domain.

## Naming Conventions

| Element | Convention | Example |
|---------|------------|---------|
| Domain folder | PascalCase, singular concept | `AssessmentEngine` |
| Models | Singular PascalCase | `AssessmentTemplate` |
| Tables | snake_case, plural | `assessment_templates` |
| Foreign keys | `{model}_id` | `organization_id`, `patient_id` |
| Services | `{Verb}{Noun}Service` or `{Domain}Service` | `CreateAssessmentTemplateService` |
| Actions | `{Verb}{Noun}Action` | `SubmitAssessmentSessionAction` |
| Form requests | `{Verb}{Noun}Request` | `StoreAssessmentTemplateRequest` |
| API resources | `{Noun}Resource` | `AssessmentTemplateResource` |
| Policies | `{Model}Policy` | `AssessmentTemplatePolicy` |
| Events | Past tense | `AssessmentSessionCompleted` |
| Enums | TitleCase keys | `CrisisSeverity::High` |
| Permissions | `{resource}.{action}` | `assessment_templates.create` |
| Routes | kebab-case URI, dot notation names | `assessment-templates`, `assessment-templates.store` |

## API Standards

### Versioning

All routes prefixed: `/api/v1/`

### Response Envelope

```json
{
  "data": { },
  "meta": { }
}
```

Errors follow Laravel's standard validation (422) and HTTP status codes.

### HTTP Methods

| Action | Method | URI pattern |
|--------|--------|-------------|
| List | GET | `/api/v1/{resource}` |
| Show | GET | `/api/v1/{resource}/{id}` |
| Create | POST | `/api/v1/{resource}` |
| Update | PUT/PATCH | `/api/v1/{resource}/{id}` |
| Delete | DELETE | `/api/v1/{resource}/{id}` |

### Pagination

Use Laravel pagination; include in `meta`:

```
?page=1&per_page=25
```

Default `per_page`: 25. Max: 100.

### Filtering & Sorting

```
?filter[status]=active&sort=-created_at
```

Document supported filters per endpoint in controller PHPDoc.

### Authentication

- Bearer token via Sanctum: `Authorization: Bearer {token}`
- Token issued at login; revoked on logout/password change.

### Status Codes

| Code | Usage |
|------|-------|
| 200 | Success (GET, PUT, PATCH) |
| 201 | Created (POST) |
| 204 | Deleted (DELETE) |
| 401 | Unauthenticated |
| 403 | Authenticated but unauthorized |
| 404 | Not found (includes cross-tenant) |
| 422 | Validation failed |
| 429 | Rate limited |

## Migration Standards

- One concern per migration file.
- Always include `organization_id` on tenant-scoped tables with an index.
- Standard columns on all tables:

```php
$table->id();
$table->foreignId('organization_id')->constrained()->cascadeOnDelete(); // when tenant-scoped
$table->timestamps();
$table->softDeletes(); // when applicable
```

- Name migrations descriptively: `create_assessment_templates_table`.
- Add composite indexes for common query patterns: `(organization_id, patient_id)`.
- Use PostgreSQL-native types where beneficial (`jsonb` for flexible config fields).
- Never modify deployed migrations—create new migrations for schema changes.
- Use UUIDs for all primary keys

## Service Class Conventions

- Services contain business logic; controllers delegate to services.
- One public entry method per action class; services may coordinate multiple actions.
- Inject dependencies via constructor property promotion.
- Return DTOs or models—never raw arrays from services.
- Wrap multi-step writes in `DB::transaction()`.
- Dispatch events **after** successful persistence.

```php
public function __construct(
    private AssessmentTemplateRepository $templates,
) {}

public function create(CreateAssessmentTemplateData $data): AssessmentTemplate
{
    return DB::transaction(function () use ($data) {
        $template = $this->templates->create($data);
        event(new AssessmentTemplateCreated($template));
        return $template;
    });
}
```

## Model Conventions

- Use `$fillable` explicitly; never `$guarded = []`.
- Cast enums, dates, and JSON columns in `casts()`.
- Define relationships with return type hints.
- Apply `BelongsToOrganization` trait on tenant-scoped models.
- Use factories for all models; define useful states (`->assigned()`, `->completed()`).

## Testing Standards

- **Framework:** PHPUnit only (no Pest).
- **Location:** Mirror domain structure under `tests/Feature/Domains/` and `tests/Unit/Domains/`.
- **Naming:** `test_{actor}_can_{action}` or descriptive method names: `testTherapistCanViewAssignedPatientAssessmentSessions`.
- **Factories:** Always use model factories; never manual `Model::create()` with hard-coded IDs.
- **Auth:** Use Sanctum `actingAs($user)` with role/permission seeding.
- **Tenant tests:** Assert cross-tenant requests return 404.
- **Assignment tests:** Assert unassigned therapist receives 403.

### Minimum coverage per feature

1. Happy path
2. Unauthorized role
3. Wrong tenant
4. Validation failure
5. Domain-specific edge case

Run affected tests after changes:

```bash
php artisan test --compact --filter=TestClassName
```

Run Pint before committing PHP changes:

```bash
vendor/bin/pint --dirty
```

## Audit Logging

Register auditable models with Spatie Activity Log:

- Log: create, update, delete on clinical and identity models.
- Do not log: read operations, analytics queries.
- Include `organization_id` in log properties for filtering.

## Environment & Config

- Secrets in `.env` only; config files use `env()` in config directory, never in application code.
- Domain-specific config: `config/eltiam.php` (future) for feature flags and clinical defaults.

## Git & PR Conventions

- Branch naming: `feature/{domain}-{short-description}`
- One domain concern per PR when possible.
- Include test coverage for new endpoints and policies.

## Related Documents

- [ELTIAM_CONTEXT.md](./ELTIAM_CONTEXT.md)
- [DOMAINS.md](./DOMAINS.md)
- [PERMISSIONS.md](./PERMISSIONS.md)
