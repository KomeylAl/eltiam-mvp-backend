# Eltiam — Project Context

## Overview

**Eltiam** is a Clinical Operating System (Clinical OS) delivered as a multi-tenant SaaS platform. It supports suicide prevention workflows through ecological momentary assessment (EMA), ecological momentary intervention (EMI), safety planning, therapist–patient monitoring, and crisis management.

The backend is **API-first** and designed to serve a web dashboard, native mobile apps, and a PWA from a single source of truth.

## Vision

Provide clinicians and care organizations with a configurable, evidence-informed platform that:

- Captures patient state in real time through dynamic assessments
- Triggers timely interventions based on assessment outcomes
- Maintains living safety plans with full version history
- Enables proactive crisis detection and coordinated response
- Preserves strict tenant isolation and role-based access for clinical data

Eltiam prioritizes **configurability over hard-coded clinical content**. Therapists define templates, questions, schedules, rules, and actions—not developers.

## Architecture Decisions

| Decision | Choice | Rationale |
|----------|--------|-----------|
| Structure | Domain-Driven Design (DDD) | Clear boundaries per clinical capability; teams can evolve domains independently |
| API style | REST, versioned (`/api/v1`) | Predictable for mobile, web, and third-party integrations |
| Multi-tenancy | Shared database, `organization_id` scoping | Simpler ops for MVP; every tenant-owned record carries `organization_id` |
| Auth | Laravel Sanctum (token-based) | Stateless API auth for mobile and SPA clients |
| Authorization | Spatie Permission + domain policies | Role permissions plus resource-level rules (e.g. assigned patients) |
| Audit | Spatie Activity Log | Immutable trail for clinical and compliance review |
| Business logic | Application services + domain actions | Controllers stay thin; testable orchestration in services |
| Data access | Eloquent within domain boundaries | Laravel-native; cross-domain access only via explicit interfaces/events |

### Multi-Tenancy Model

- Every organization is an isolated tenant.
- All tenant-scoped tables include `organization_id`.
- Global queries **must** filter by the authenticated user's organization (except Super Admin).
- Super Admin operates across organizations via explicit, audited cross-tenant actions.

### Assignment Model

- Therapists are linked to patients through an **assignment** relationship within an organization.
- Therapists may only read/write data for **assigned** patients.
- Patients may only access **their own** data.
- Organization Admins manage therapists and patients within their organization.

## Technology Stack

| Layer | Technology |
|-------|------------|
| Runtime | PHP 8.4 |
| Framework | Laravel 13 |
| Database | PostgreSQL |
| Authentication | Laravel Sanctum |
| RBAC | Spatie Laravel Permission |
| Audit logging | Spatie Laravel Activity Log |
| Queue / jobs | Laravel queues (Redis recommended in production) |
| Testing | PHPUnit 12, Laravel factories |
| Code style | Laravel Pint |

## Domain Overview

Eltiam is organized into bounded contexts. Each domain owns its models, services, policies, and API resources.

| Domain | Purpose |
|--------|---------|
| **Identity & Access** | Users, authentication, roles, permissions, sessions |
| **Organizations** | Tenant lifecycle, org settings, membership |
| **Therapists** | Therapist profiles, credentials, patient assignments |
| **Patients** | Patient profiles, enrollment, care relationships |
| **Assessment Engine (EMA)** | Templates, questions, schedules, assessment sessions |
| **Intervention Engine (EMI)** | Rules, triggers, actions, intervention execution |
| **Safety Plans** | Patient safety plans with versioning |
| **Crisis Management** | Crisis events, escalation, resolution tracking |
| **Notifications** | Delivery of alerts, reminders, and system messages |
| **Analytics** | Aggregated reporting and trend data (read-only views) |
| **Audit Logs** | System-wide activity and compliance audit trail |

See [DOMAINS.md](./DOMAINS.md) for responsibilities and boundaries.

## Key Product Flows

### Assessment (EMA)

1. Therapist creates an assessment template with questions, answer options, and a schedule.
2. System generates assessment sessions for assigned patients per schedule.
3. Patient submits responses via API.
4. Completed sessions are available to the assigned therapist and feed the Intervention Engine.

### Intervention (EMI)

1. Therapist defines rules: trigger conditions (e.g. answer thresholds) and actions (e.g. notify therapist, send resource).
2. On assessment completion, the engine evaluates rules against answers.
3. Matching rules execute configured actions and log outcomes.

### Safety Plan

1. Patient or therapist creates/updates a safety plan.
2. Each save creates a new **version**; prior versions remain immutable.
3. Assigned therapist can review and co-edit.

## Non-Goals (MVP Foundation)

- Per-tenant database isolation
- Real-time video/telehealth
- Billing and subscription management (future domain)
- FHIR/HL7 integration (future phase)

## Related Documents

- [DOMAINS.md](./DOMAINS.md) — Domain boundaries and responsibilities
- [PERMISSIONS.md](./PERMISSIONS.md) — Roles, permissions, access rules
- [DEVELOPMENT_RULES.md](./DEVELOPMENT_RULES.md) — Coding and API conventions
