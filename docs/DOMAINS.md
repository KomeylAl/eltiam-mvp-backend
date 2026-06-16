# Eltiam — Domain Boundaries

Each domain is a bounded context under `app/Domains/{DomainName}/`. Domains communicate through **application services**, **domain events**, or **shared kernel** types—never by reaching into another domain's models directly.

## Domain Map

```
┌─────────────────────────────────────────────────────────────┐
│                    Identity & Access                         │
│              (auth, users, roles, permissions)               │
└──────────────────────────┬──────────────────────────────────┘
                           │
┌──────────────────────────▼──────────────────────────────────┐
│                     Organizations                            │
│                  (tenant root, settings)                     │
└───────┬──────────────────────────────────────────┬──────────┘
        │                                          │
┌───────▼────────┐                        ┌────────▼─────────┐
│   Therapists   │◄── assignments ───────►│    Patients      │
└───────┬────────┘                        └────────┬─────────┘
        │                                          │
        │         ┌────────────────────────────────┤
        │         │                                │
┌───────▼─────────▼──┐  ┌──────────────┐  ┌───────▼──────────┐
│ Assessment Engine  │  │ Intervention │  │  Safety Plans    │
│       (EMA)        │──►│ Engine (EMI) │  │  (versioned)     │
└────────────────────┘  └──────┬───────┘  └──────────────────┘
                               │
                    ┌──────────▼──────────┐
                    │ Crisis Management   │
                    └──────────┬──────────┘
                               │
              ┌────────────────┼────────────────┐
              │                │                │
     ┌────────▼────┐  ┌────────▼────┐  ┌───────▼───────┐
     │Notifications│  │  Analytics  │  │  Audit Logs   │
     └─────────────┘  └─────────────┘  └───────────────┘
```

---

## Identity & Access

**Owns:** User accounts, authentication tokens, role/permission assignments, password resets, API session lifecycle.

**Does not own:** Organization membership details (Organizations), clinical profiles (Therapists/Patients).

**Key interactions:**
- Validates credentials and issues Sanctum tokens
- Resolves the authenticated user's role and `organization_id`
- Publishes `UserRegistered`, `UserAuthenticated` events

**Boundary rule:** Other domains reference `user_id` but never mutate User credentials or roles directly—use Identity services.

---

## Organizations

**Owns:** Organization records, tenant settings, org-level configuration, membership linking users to organizations.

**Does not own:** Clinical data, assessment templates, or patient records.

**Key interactions:**
- Root tenant entity; all other domains scope data by `organization_id`
- Organization Admin manages users within the org via Identity & Access

**Boundary rule:** Creating an organization does not auto-create therapists/patients—those are separate domain operations.

---

## Therapists

**Owns:** Therapist profiles, professional metadata, therapist–patient **assignments**, caseload views.

**Does not own:** Patient clinical responses, assessment templates (Assessment Engine), or user authentication.

**Key interactions:**
- Links a User (Identity) to an organization-scoped therapist profile
- Assignment service gates therapist access to patient data across all clinical domains

**Boundary rule:** Assignment checks live in a shared policy/trait consumed by clinical domains; assignment CRUD lives here.

---

## Patients

**Owns:** Patient profiles, enrollment status, demographic/clinical identifiers permitted by the org.

**Does not own:** Assessment sessions, safety plan content, crisis events.

**Key interactions:**
- Links a User (Identity) to an organization-scoped patient profile
- Referenced by Assessment, Safety Plans, Crisis Management

**Boundary rule:** Patients domain exposes a read interface for profile data; clinical domains store `patient_id` foreign keys.

---

## Assessment Engine (EMA)

**Owns:** Assessment templates, questions, answer options, schedules, generated sessions, submitted responses.

**Does not own:** Intervention rules (Intervention Engine), notifications (Notifications).

**Key responsibilities:**
- Therapists create and publish configurable templates
- Schedules generate pending sessions for assigned patients
- Patients submit session responses
- On session completion, emits `AssessmentSessionCompleted` event

**Boundary rule:** Templates and responses are immutable after submission; edits create new template versions (future enhancement) or new sessions—not retroactive changes.

---

## Intervention Engine (EMI)

**Owns:** Intervention rules, trigger definitions, action definitions, rule evaluation, execution logs.

**Does not own:** Assessment content, notification delivery infrastructure.

**Key responsibilities:**
- Therapists define rules with triggers (based on assessment answers, scores, or thresholds)
- Therapists define actions (notify, flag crisis, assign follow-up assessment)
- Evaluates rules when Assessment Engine emits completion events
- Emits `InterventionTriggered`, `CrisisFlagRaised` events

**Boundary rule:** Reads assessment answers via Assessment Engine service interface—never queries assessment tables directly from controllers.

---

## Safety Plans

**Owns:** Safety plan documents, plan sections/items, version history.

**Does not own:** Patient profile (Patients), crisis events (Crisis Management).

**Key responsibilities:**
- Plans belong to a patient within an organization
- Every update creates a new version; previous versions are read-only
- Therapists review and co-edit assigned patients' plans

**Boundary rule:** Current plan is the latest version; historical versions are never mutated.

---

## Crisis Management

**Owns:** Crisis events, severity levels, escalation state, resolution notes, responder actions.

**Does not own:** Intervention rule definitions, notification transport.

**Key responsibilities:**
- Records crisis events (manual or system-triggered from EMI)
- Tracks escalation workflow and resolution
- Surfaces active crises to assigned therapists and org admins

**Boundary rule:** Crisis creation may be triggered by EMI but crisis lifecycle is owned here.

---

## Notifications

**Owns:** Notification records, delivery channels, read/unread state, notification preferences.

**Does not own:** Business logic that decides *when* to notify (that lives in source domains).

**Key responsibilities:**
- Receives notification requests from EMI, Crisis, Assessment (reminders)
- Delivers via configured channels (in-app, email, push—future)
- Stores delivery status and user read state

**Boundary rule:** Source domains call `NotificationService::dispatch()`—they do not send mail/push directly.

---

## Analytics

**Owns:** Read models, aggregated metrics, reporting queries.

**Does not own:** Source transactional data in other domains.

**Key responsibilities:**
- Org-level and therapist-level dashboards
- Assessment completion rates, trend analysis, crisis frequency
- Read-only; no mutation endpoints

**Boundary rule:** Analytics reads from materialized views or query services—never writes to clinical tables.

---

## Audit Logs

**Owns:** Immutable audit trail via Spatie Activity Log configuration, retention policies, audit query API.

**Does not own:** Domain business logic.

**Key responsibilities:**
- Logs create/update/delete on sensitive models across all domains
- Provides Super Admin and Organization Admin audit views
- Supports compliance export (future)

**Boundary rule:** Domains register auditable models; Audit Logs domain provides query/filter APIs only.

---

## Cross-Domain Rules

1. **Tenant scoping:** Every query on tenant data filters by `organization_id`.
2. **Assignment scoping:** Therapists access only assigned patients; enforced in policies, not controllers.
3. **No cross-domain model access:** Use `{Domain}/Services/` or `{Domain}/Contracts/` interfaces.
4. **Events over direct calls:** Prefer domain events for async side effects (notifications, EMI evaluation).
5. **Shared kernel:** `organization_id`, base enums, and assignment-check traits live in `app/Shared/` or `app/Support/`.
