# Eltiam — Roles & Permissions

Authorization uses **Spatie Laravel Permission** for role-permission mapping, plus **Laravel Policies** for resource-level rules (tenant scoping, patient assignment).

## Roles

| Role | Scope | Description |
|------|-------|-------------|
| **Super Admin** | Global | Platform operator. Manages organizations and cross-tenant settings. |
| **Organization Admin** | Organization | Manages org users, therapists, patients, and org settings. |
| **Therapist** | Organization + assigned patients | Creates assessments/interventions; monitors assigned caseload. |
| **Patient** | Self only | Completes assessments, manages own safety plan, views own data. |

A user holds **one primary role per organization**. Super Admin is a global role not tied to `organization_id`.

## Permission Naming Convention

Permissions follow `{resource}.{action}` using snake_case resources:

```
organizations.view
organizations.create
organizations.update
organizations.delete

therapists.view
therapists.create
therapists.update
therapists.delete
therapists.assign_patients

patients.view
patients.create
patients.update
patients.delete

assessment_templates.view
assessment_templates.create
assessment_templates.update
assessment_templates.delete
assessment_templates.publish

assessment_sessions.view
assessment_sessions.submit

intervention_rules.view
intervention_rules.create
intervention_rules.update
intervention_rules.delete

safety_plans.view
safety_plans.create
safety_plans.update

crisis_events.view
crisis_events.create
crisis_events.update
crisis_events.resolve

notifications.view

analytics.view

audit_logs.view
```

## Role → Permission Matrix

| Permission | Super Admin | Org Admin | Therapist | Patient |
|------------|:-----------:|:---------:|:---------:|:-------:|
| `organizations.*` | ✓ (all orgs) | view, update (own) | — | — |
| `therapists.*` | ✓ | ✓ (own org) | view (self) | — |
| `therapists.assign_patients` | ✓ | ✓ | — | — |
| `patients.*` | ✓ | ✓ (own org) | view (assigned) | view (self) |
| `patients.create/update/delete` | ✓ | ✓ | — | — |
| `assessment_templates.*` | ✓ | view | ✓ (own templates) | — |
| `assessment_sessions.view` | ✓ | ✓ (org) | ✓ (assigned) | ✓ (own) |
| `assessment_sessions.submit` | — | — | — | ✓ (own) |
| `intervention_rules.*` | ✓ | view | ✓ (own rules) | — |
| `safety_plans.view` | ✓ | ✓ (org) | ✓ (assigned) | ✓ (own) |
| `safety_plans.create/update` | ✓ | — | ✓ (assigned) | ✓ (own) |
| `crisis_events.view` | ✓ | ✓ (org) | ✓ (assigned) | ✓ (own) |
| `crisis_events.create` | ✓ | ✓ | ✓ (assigned) | ✓ (own) |
| `crisis_events.resolve` | ✓ | ✓ | ✓ (assigned) | — |
| `notifications.view` | ✓ | ✓ | ✓ | ✓ |
| `analytics.view` | ✓ (all) | ✓ (org) | ✓ (caseload) | — |
| `audit_logs.view` | ✓ (all) | ✓ (org) | — | — |

✓ = full CRUD where applicable. Partial access is noted in parentheses.

## Access Rules

### Tenant Isolation

1. Every authenticated request resolves `organization_id` from the user's membership (except Super Admin).
2. All list/show/update/delete queries append `where organization_id = :org`.
3. Cross-tenant access returns **404** (not 403) to avoid leaking resource existence.

### Therapist → Patient Assignment

Therapists may access a patient record only if an active assignment exists:

```
therapist_assignments: therapist_id, patient_id, organization_id, assigned_at, revoked_at
```

Enforced in `{Resource}Policy::view/update/delete` via `AssignedPatientPolicy` trait or shared gate.

### Patient Self-Access

Patients may only access resources where `patient.user_id = auth()->id()`.

### Super Admin

- Bypasses organization scoping when explicitly flagged (e.g. `actingAsSuperAdmin()` in tests).
- All Super Admin actions on tenant data are audit-logged.
- Super Admin does **not** impersonate clinical roles without a separate audited impersonation flow (future).

### Assessment & Intervention Ownership

- Therapists create templates and rules within their organization.
- Org Admins can view all org templates/rules but typically do not create clinical content.
- Patients never see template/rule configuration—only assigned sessions and outcomes relevant to them.

### Safety Plan Versioning Access

- View: any version the user has `safety_plans.view` for.
- Update: creates a new version; prior versions remain readable but not editable.

## Policy vs Permission

| Layer | Responsibility |
|-------|----------------|
| **Permission** (Spatie) | Can this role perform this action type at all? |
| **Policy** (Laravel) | Can this user perform this action on *this specific* record? |

Example: a Therapist has `patients.view` permission, but `PatientPolicy::view` still checks assignment.

## Middleware Stack (API)

```
auth:sanctum
  → EnsureOrganizationContext (sets org scope)
  → role/permission middleware (Spatie)
  → Controller → Policy authorization
```

## Seeding Order

1. Permissions (all)
2. Roles with permission assignments
3. Super Admin user (global)
4. Demo organization + Org Admin (development only)

See [DEVELOPMENT_RULES.md](./DEVELOPMENT_RULES.md) for implementation conventions.
