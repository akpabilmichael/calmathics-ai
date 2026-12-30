# CalMathics Peer Learning — Phase 1 Inspection & Implementation Plan

**Status:** Phases 1–4 approved and implemented. See `PHASE_2_COMPLETION.md`, `PHASE_3_COMPLETION.md` and `PHASE_4_COMPLETION.md` for delivered scope, verification and deployment notes.
**Inspected:** 18 November 2026
**Framework:** Laravel 12.69.2, PHP ^8.2, Livewire 3 + Volt, Blade, Tailwind 3, Vite 6
**Test baseline:** `vendor/bin/pest` → 73 passed, 299 assertions, 16.64s
**Guiding principle:** *Learn Together. Lift Others.*

---

## 1. Existing architecture and reusable components

### 1.1 Application structure

| Area | Current implementation | Reuse for Peer Learning |
|---|---|---|
| Authentication | Phone + OTP registration/login in `app/Http/Controllers/PhoneAuthController.php`; staff email login via Volt in `routes/auth.php` | Reuse unchanged. Peer profiles attach to existing `users` rows. No second auth system. |
| Authorisation | `app/Http/Middleware/AdminMiddleware.php` (`role === 'admin'`), `EnsurePhoneVerified.php`, aliases in `bootstrap/app.php` | Reuse `admin` and `phone.verified`; add peer-specific middleware only for enrolment/status. |
| Roles | Single `users.role` string: `student`, `teacher`, `admin` | Do **not** add mentor/mentee global roles. Mentor is a capability inside Peer Learning. |
| Public layout | `<x-site-page>` in `resources/views/components/site-page.blade.php`, custom CSS variables, CalMathics Blue/Gold, Inter + Sora | Reuse brand tokens and visual language for the Peer Learning landing page and layout. |
| Admin layout | `resources/views/layouts/admin.blade.php` (Blade `@extends`) | Extend for the Peer Learning admin section, add nav links. |
| Student dashboard | `resources/views/dashboard.blade.php`, `profile-enhanced.blade.php`, game shells | Reuse compact user area, card patterns, responsive rules. |
| Games | Controller-driven flows, `GameSession`/`GameQuestion`, `GameQuestionGenerator`, signed challenge links | Link to games as collaborative study; optionally use `game_questions` for mentor assessment. Do not duplicate games. |
| AI Tutor | `AiTutorController`, `/ai-tutor`, rate-limited POST | Link out; do not modify or duplicate. |
| Curriculum | `curriculum_subjects`, `curriculum_levels`, `curriculum_strands`, `curriculum_contents`; `CurriculumSeeder` currently seeds Core Maths and Further Maths | Reuse `curriculum_subjects` as the subject master list and `curriculum_contents` as topic references. |
| Activity tracking | `app/Services/UsageTracker.php`, `usage_logs` | Keep separate from peer rewards; optionally log peer feature usage later. |
| Rate limiting | Named limiters in `app/Providers/AppServiceProvider.php` (`ai-tutor`, `ai-transcribe`) | Add named peer limiters in the same provider. |
| Tests | Pest 4, `RefreshDatabase`, SQLite `:memory:` per `phpunit.xml` | Add feature tests per workflow and an authorization matrix. |
| Branding | Navy `#060D20`, blue `#4567B7`, gold `#D4A72C`, soft blue `#EEF3FF`, Inter/Sora | Apply consistently. No redesign of unrelated pages. |

### 1.2 Key findings

1. **No school entity exists.** `users.school_name` is free text (`add_phone_fields_to_users_table.php`). Peer Learning needs a managed `schools` table and a `regions` reference. `users.school_name` should remain untouched for backward compatibility.
2. **No regions, academic programmes, or SHS levels exist.** These must be introduced. SHS level is a fixed four-value domain (`Pre-SHS`, `SHS 1–3`) and is safe as a PHP enum; schools, regions, programmes and subjects must be database-managed.
3. **Only two subjects exist in the curriculum tables.** Core Mathematics and Further Mathematics are seeded. Physics, Chemistry, Biology and Economics must be added as managed rows, ideally by extending `curriculum_subjects` with `is_active`/`sort_order`.
4. **No `notifications` table exists.** Laravel's database notification channel needs the standard migration.
5. **No policies directory exists.** All authorisation is currently middleware/controller-level. Peer Learning must add policies because participants must only access their own requests, sessions, messages and reports.
6. **No audit log exists.** Administrative actions need an immutable record.
7. **No unrestricted messaging framework exists** — a good starting point. Peer communication can be introduced only inside structured sessions, groups and Q&A.
8. **Phone verification is the platform gate** for student features (`/games`, `/ai-tutor`). Peer routes should use the same gate for consistency, but the public landing page and conduct/safeguarding pages remain public.
9. **Login redirects to `/games` via `intended()`** (`PhoneAuthController`). Peer routes behind `auth` will set the intended URL automatically; no auth changes are required.
10. **Admin guests are redirected to `staff.login`**; new admin routes inherit this behaviour.
11. **Timezone is UTC** (`config/app.php`). Ghana is UTC+0, so scheduling is safe; display labels should still use `Africa/Accra`.
12. **Tests run on SQLite in memory.** Migrations must avoid MySQL-only features (no full-text indexes, no partial unique indexes). Use application-level uniqueness plus idempotency keys.
13. **The main site nav already has 8 items**; adding a ninth may crowd the 980px breakpoint. The breakpoint or item spacing must be checked.
14. **`DatabaseSeeder` creates a test user.** Do not extend it for production reference data. Use a dedicated, idempotent reference seeder documented in the deployment runbook.

---

## 2. Recommended Peer Learning database structure

### 2.1 Design principles

- **Reuse `users`** — one account per student, with participation capabilities attached. No mentor/mentee accounts.
- **Reuse `curriculum_subjects`** — extend it, do not create a duplicate subject table.
- **Normalise schools and regions** — free-text school names cannot support cross-school matching or verification.
- **Per-subject mentor qualification** — a student can be approved in Physics but not Chemistry.
- **Ledger-based rewards** — points are recorded as transactions with idempotency keys; balances are denormalised only for speed.
- **Moderation evidence is retained** — soft deletes and audit records; no hard deletion of reported content.
- **String columns + PHP backed enums** — avoids fragile database enums and keeps SQLite/MySQL parity.
- **Foreign keys and indexes on every relationship/filter column** — discovery and moderation are query-heavy.
- **Data minimisation** — no address, no guardian contact in public models; sensitive fields encrypted.
- **No unrestricted DMs** — messages belong to a session or group thread and are reportable.

### 2.2 Existing tables to alter

| Table | Change | Reason |
|---|---|---|
| `curriculum_subjects` | Add `is_active` (default true), `sort_order` (default 0) | Admin-managed subject availability for Peer Learning without affecting existing game queries. |
| `users` | **No schema change.** Add Eloquent relationships only. | Avoid impacting authentication, games, orders or admin screens. |
| `notifications` | Create standard Laravel table | Database notifications for requests, decisions, sessions, reports. |

### 2.3 New tables — reference and organisation

| Table | Purpose | Key columns / constraints |
|---|---|---|
| `regions` | Ghana's 16 regions | `name` unique, `code` unique, `is_active`, `sort_order` |
| `schools` | Managed SHS directory | `region_id` FK, `name`, `slug` unique, `district`, `ownership`, `gender`, `is_active`, `is_verified`, `created_by`, timestamps, soft deletes; unique (`name`,`region_id`); index (`region_id`,`is_active`) |
| `academic_programmes` | SHS programmes | `name`, `slug` unique, `is_active`, `sort_order` |
| `peer_settings` | Runtime configuration | `key` unique, `value` JSON, `updated_by`, timestamps |

### 2.4 New tables — student identity, onboarding and safeguarding

| Table | Purpose | Key columns / constraints |
|---|---|---|
| `peer_profiles` | One participation profile per user | `user_id` unique FK; `participant_type` (`student`,`teacher_supporter`); `display_name`; `handle` unique; `school_id`; `region_id`; `shs_level`; `academic_programme_id`; `date_of_birth` (encrypted); `bio`; `availability_preferences` JSON; `participation_status`; `school_verification_status`; `school_verified_at/by`; `mentor_status`; mentor fields (`mentor_headline`, `mentor_bio`, `is_accepting_requests`, `max_mentees`, `sessions_completed`, `rating_avg`, `rating_count`, `approved_at`, `suspended_at`); `points_balance`; `onboarding_completed_at`; `last_active_at`; `settings` JSON; soft deletes |
| `peer_guardian_consents` | Consent record for under-18s | `user_id`, `peer_profile_id`, encrypted guardian name/contact, `relationship`, `consent_version`, `consented_at`, `verification_method`, `verified_by/at`, `revoked_at`, hashed IP |
| `peer_subject_interests` | Subjects a student is interested in | `peer_profile_id`, `curriculum_subject_id`, unique pair |
| `peer_learning_needs` | Subjects/topics where help is needed | `peer_profile_id`, `curriculum_subject_id`, `topic`, `priority`, `notes`, `is_active` |
| `peer_school_requests` | Request an unlisted school | `user_id`, proposed `name`, `region_id`, `district`, evidence path (private), `status`, reviewer fields |
| `peer_blocks` | Student-to-student blocking | `blocker_id`, `blocked_id`, unique pair, reason, timestamps |

**Why mentor fields live on `peer_profiles`:** one optional 1:1 extension avoids a join on every discovery query and keeps identity in one place. Mentor approval is still governed by `mentor_status` and per-subject qualifications.

### 2.5 New tables — mentor applications and qualifications

| Table | Purpose | Key columns / constraints |
|---|---|---|
| `peer_mentor_applications` | Application lifecycle | `user_id` unique, `peer_profile_id`, `motivation`, `academic_strengths`, `experience`, `availability` JSON, `status`, `attempts`, `assessment_method`, `assessment_score`, `assessment_passed`, reviewer fields, decision notes |
| `peer_mentor_application_subjects` | Per-subject request/assessment | `application_id`, `curriculum_subject_id`, `status`, `score`, `assessed_by/at`, `notes`; unique pair |
| `peer_mentor_subjects` | Approved capabilities that drive discovery | `user_id`, `curriculum_subject_id`, `status` (`approved`,`suspended`,`revoked`), `approved_by/at`, `revoked_at`, `application_subject_id`; unique (`user_id`,`curriculum_subject_id`) |
| `peer_availability_slots` | Structured availability for matching | `user_id`, `day_of_week` 0–6, `start_time`, `end_time`, `is_active`; index (`user_id`,`day_of_week`) |

### 2.6 New tables — mentoring requests, relationships and sessions

| Table | Purpose | Key columns / constraints |
|---|---|---|
| `peer_mentoring_requests` | Mentee request to a mentor | `mentee_id`, `mentor_id`, `curriculum_subject_id`, `topic`, `message`, `preferred_format`, `preferred_times` JSON, `status`, `responded_at`, `decline_reason`; indexes (`mentor_id`,`status`), (`mentee_id`,`status`) |
| `peer_mentoring_relationships` | Active mentoring link | `mentor_id`, `mentee_id`, `curriculum_subject_id`, `request_id` unique, `status`, `started_at`, `ended_at`; unique active-pair enforced in service/transaction |
| `peer_mentoring_sessions` | Structured session record | `relationship_id` NULL for group sessions, `request_id`, `study_group_id` nullable, `mentor_id`, `created_by`, `curriculum_subject_id`, `title`, `agenda`, `scheduled_start_at`, `scheduled_end_at`, `duration_minutes`, `format`, `status`, completion/cancellation fields, `resource_id` optional |
| `peer_session_participants` | Group/1:1 attendance | `session_id`, `user_id`, `role`, `attended`, `joined_at`; unique pair |
| `peer_session_messages` | Safe in-session communication | `session_id`, `sender_id`, `body` (max 2,000), `type`, `moderated_status`, `hidden_by/at`, `report_count`; index (`session_id`,`created_at`) |
| `peer_session_feedback` | Post-session feedback | `session_id`, `author_id`, `role`, `rating` 1–5, `helpful`, `comments`; unique (`session_id`,`author_id`) |

**Session rule:** no external meeting links or phone numbers. MVP sessions are structured records plus an in-platform, moderated message thread. This keeps communication monitorable and reportable.

### 2.7 New tables — study groups

| Table | Purpose | Key columns / constraints |
|---|---|---|
| `peer_study_groups` | Student-created groups | `owner_id`, `curriculum_subject_id`, `name`, `slug` unique, `description`, `objectives`, `school_id` nullable, `region_id` nullable, `visibility`, `status`, `max_members`, `meeting_schedule`; indexes (`curriculum_subject_id`,`status`), (`visibility`,`status`) |
| `peer_study_group_members` | Membership and moderators | `group_id`, `user_id`, `role`, `status`, `joined_at`, `invited_by`; unique pair |
| `peer_study_group_invites` | Cross-school invitations | `group_id`, `created_by`, `token` unique, `expires_at`, `max_uses`, `uses_count` |
| `peer_study_group_posts` | Group discussion/announcements | `group_id`, `author_id`, `body`, `type`, `is_pinned`, `status`, `report_count` |

### 2.8 New tables — academic questions and answers

| Table | Purpose | Key columns / constraints |
|---|---|---|
| `peer_questions` | Subject-based questions | `user_id`, `curriculum_subject_id`, `curriculum_content_id` nullable, `title`, `body`, `status`, `views_count`, `answers_count`, `is_flagged`; indexes (`curriculum_subject_id`,`status`,`created_at`) |
| `peer_answers` | Answers to questions | `question_id`, `user_id`, `body`, `is_accepted`, `helpful_count`, `status`; index (`question_id`,`created_at`) |
| `peer_answer_votes` | Helpful marks | `answer_id`, `user_id`, unique pair |
| `peer_comments` | Comments on answers/group posts | `user_id`, polymorphic `commentable`, `body`, `status`, `parent_id`, `report_count`; index (`commentable_type`,`commentable_id`) |

### 2.9 New tables — resources, goals and progress

| Table | Purpose | Key columns / constraints |
|---|---|---|
| `peer_resources` | Approved learning references | `created_by`, `curriculum_subject_id` nullable, `title`, `description`, `type`, `url`, `curriculum_content_id` nullable, `is_approved`, `is_active` |
| `peer_session_resources` | Resources attached to a session | `session_id`, `resource_id`, unique pair |
| `peer_learning_goals` | Student learning goals | `user_id`, `curriculum_subject_id`, `title`, `description`, `target_type`, `target_value`, `current_value`, `status`, `due_date` |
| `peer_progress_events` | Activity/progress feed | `user_id`, `type`, `source_type/id`, `points`, `metadata` JSON, `occurred_at`; index (`user_id`,`occurred_at`) |

### 2.10 New tables — rewards, recognition and certificates

| Table | Purpose | Key columns / constraints |
|---|---|---|
| `peer_point_rules` | Admin-configurable reward rules | `key` unique, `label`, `description`, `points`, `daily_cap`, `is_active`, `conditions` JSON |
| `peer_point_transactions` | Immutable points ledger | `user_id`, `rule_id`, `points` signed, `reason`, `reference_type/id`, `awarded_by`, `idempotency_key` unique, `created_at` |
| `peer_badges` | Badge definitions | `key` unique, `name`, `description`, `criteria_type`, `criteria_value`, `icon`, `is_active`, `sort_order` |
| `peer_badge_awards` | Badge awards | `badge_id`, `user_id`, `awarded_by`, `evidence` JSON, `awarded_at`; unique pair |
| `peer_certificates` | Verifiable certificates | `user_id`, `type`, `title`, `certificate_number` unique, `verification_token` unique, `issued_by/at`, `period_start/end`, `sessions_count`, `status`, `revoked_at/reason` |

**Rewards integrity:** points are awarded only for verified activity (completed + confirmed session, accepted/helpful answer, resolved question). Every award has an idempotency key so retries cannot double-credit. Daily caps and rule values are admin-configurable. No rule references purchases or Toolkit ownership.

### 2.11 New tables — reports, moderation and audit

| Table | Purpose | Key columns / constraints |
|---|---|---|
| `peer_reports` | Reports on users/content | `reporter_id`, `reported_user_id` nullable, polymorphic `reportable`, `category`, `details`, `status`, `priority`, `assigned_to`, `resolution_notes`, `resolved_at`; indexes (`status`,`priority`), (`reported_user_id`) |
| `peer_moderation_actions` | Enforced decisions | `moderator_id`, `target_user_id`, `action`, `reason`, `metadata` JSON, `expires_at`, `created_at` |
| `peer_audit_logs` | Immutable admin audit trail | `actor_id`, `action`, `auditable_type/id`, `description`, `before/after` JSON, `ip_hash`, `created_at`; no update/delete routes |

**Total:** 41 new tables (40 peer tables plus the standard `notifications` table), with three columns added to `curriculum_subjects`. Tables are created phase by phase, not all at once.

---

## 3. Required new files

### 3.1 Configuration, routing and bootstrapping

- `config/peer.php` — age limits, guardian-consent policy, request expiry, session duration, point defaults, URL allowlist, feature flags.
- `routes/peer-learning.php` — all student and admin peer routes; required from `routes/web.php`.
- `app/Http/Middleware/EnsurePeerEnrolled.php` — profile exists and onboarding is complete, else redirect to `/peer-learning/join`.
- `app/Http/Middleware/EnsurePeerActive.php` — blocks suspended/restricted/withdrawn accounts with a clear notice; handles pending consent.
- `app/Http/Middleware/EnsurePeerMentor.php` — mentor-only routes (availability management).
- `app/Casts/EncryptedDate.php` — encrypted date of birth with Carbon access.
- `app/Support/Peer/ContentGuard.php` — detects phone numbers, emails, social handles and non-allowlisted URLs in free text.
- `app/Support/Peer/PeerPresenter.php` — safe public profile arrays; never exposes phone/email/full name.

### 3.2 Enums (`app/Enums/Peer/`)

`ParticipantType`, `ShsLevel`, `ParticipationStatus`, `SchoolVerificationStatus`, `MentorStatus`, `MentorApplicationStatus`, `MentorSubjectStatus`, `MentoringRequestStatus`, `MentoringRelationshipStatus`, `SessionStatus`, `SessionFormat`, `SessionMessageType`, `GroupStatus`, `GroupMemberStatus`, `GroupVisibility`, `QuestionStatus`, `AnswerStatus`, `ReportStatus`, `ReportCategory`, `ModerationAction`, `BadgeCriteria`, `PointRuleKey`, `CertificateType`, `GoalStatus`, `ProgressEventType`.

Each is a backed enum with `label()` and, where useful, `badgeClass()` for consistent UI.

### 3.3 Models (`app/Models/Peer/`)

`PeerProfile`, `GuardianConsent`, `SchoolRequest`, `SubjectInterest`, `LearningNeed`, `MentorApplication`, `MentorApplicationSubject`, `MentorSubject`, `AvailabilitySlot`, `MentoringRequest`, `MentoringRelationship`, `MentoringSession`, `SessionParticipant`, `SessionMessage`, `SessionFeedback`, `StudyGroup`, `StudyGroupMember`, `StudyGroupInvite`, `StudyGroupPost`, `PeerQuestion`, `PeerAnswer`, `AnswerVote`, `PeerComment`, `PeerResource`, `SessionResource`, `LearningGoal`, `ProgressEvent`, `PointRule`, `PointTransaction`, `Badge`, `BadgeAward`, `Certificate`, `Report`, `Block`, `ModerationAction`, `AuditLog`, `Setting`.

Reference models in `app/Models/`: `Region`, `School`, `AcademicProgramme`.

All models: `$fillable`, casts, relationships, scopes (`active`, `visible`, `approved`), and `SoftDeletes` where moderation evidence matters.

### 3.4 Policies (`app/Policies/Peer/`)

`PeerProfilePolicy`, `MentorApplicationPolicy`, `MentoringRequestPolicy`, `MentoringSessionPolicy`, `SessionMessagePolicy`, `StudyGroupPolicy`, `StudyGroupPostPolicy`, `PeerQuestionPolicy`, `PeerAnswerPolicy`, `PeerCommentPolicy`, `PeerReportPolicy`, `PeerCertificatePolicy`, `PeerResourcePolicy`.

Each policy includes a `before()` admin override and explicit ownership/participant checks. Backend checks are authoritative; UI hiding is secondary.

### 3.5 Services (`app/Services/Peer/`)

`PeerEnrollmentService`, `GuardianConsentService`, `SchoolDirectoryService`, `MentorApplicationService`, `MentorAssessmentService`, `MentorMatchingService`, `MentoringRequestService`, `MentoringSessionService`, `StudyGroupService`, `AcademicDiscussionService`, `RewardService`, `BadgeService`, `CertificateService`, `ModerationService`, `SafeguardingService`, `PeerNotificationService`, `PeerAuditService`.

Critical service rules:

- Enrolment, request acceptance, session scheduling and reward awards run in **database transactions** with row locks where double-actions are possible.
- `MentoringRequestService::accept()` re-checks mentor capacity, blocks, duplicate relationships and request status inside the transaction.
- `RewardService` uses `idempotency_key` and daily-cap checks inside a transaction.
- `MentorApplicationService` never approves automatically; it records assessment outcomes and requires an explicit admin decision (or an auto-scored quiz followed by admin approval, per configuration).

### 3.6 Form Requests (`app/Http/Requests/Peer/`)

Student: `StoreOnboardingRequest`, `UpdateProfileRequest`, `StoreGuardianConsentRequest`, `StoreSchoolRequest`, `StoreMentorApplicationRequest`, `UpdateAvailabilityRequest`, `StoreMentoringRequest`, `StoreSessionRequest`, `StoreSessionMessageRequest`, `StoreSessionFeedbackRequest`, `StoreStudyGroupRequest`, `StoreGroupPostRequest`, `StoreQuestionRequest`, `StoreAnswerRequest`, `StoreCommentRequest`, `StoreReportRequest`.

Admin: `ReviewMentorApplicationRequest`, `StoreSchoolRequest`, `UpdateSchoolRequest`, `VerifySchoolRequest`, `SuspendProfileRequest`, `ResolveReportRequest`, `UpdatePointRuleRequest`, `StoreBadgeRequest`, `IssueCertificateRequest`, `UpdatePeerSettingsRequest`.

All requests validate enums with `Rule::enum`, lengths, ownership, subject existence/active state, and `ContentGuard` rules.

### 3.7 Controllers

Student (`app/Http/Controllers/Peer/`):
`LandingController`, `OnboardingController`, `DashboardController`, `ProfileController`, `MentorDirectoryController`, `MentorApplicationController`, `MentoringController`, `SessionController`, `StudyGroupController`, `QuestionController`, `AnswerController`, `CommentController`, `ResourceController`, `AchievementController`, `ReportController`, `BlockController`, `NotificationController`, `CertificateVerificationController`.

Admin (`app/Http/Controllers/Admin/Peer/`):
`DashboardController`, `StudentController`, `MentorApplicationController`, `MentorController`, `SchoolController`, `CatalogController`, `SessionController`, `GroupController`, `QuestionController`, `ReportController`, `RewardController`, `SettingsController`, `AuditLogController`.

### 3.8 Notifications (`app/Notifications/Peer/`)

`MentoringRequestReceived`, `MentoringRequestAnswered`, `SessionScheduled`, `SessionReminder`, `SessionCompleted`, `MentorApplicationDecision`, `StudyGroupInvite`, `AnswerMarkedHelpful`, `ContentModerated`, `ReportResolved`, `BadgeAwarded`, `CertificateIssued`, `AccountRestricted`.

Database channel first; dispatch `afterCommit()`. No SMS/email to students by default to avoid exposing or over-collecting contact data.

### 3.9 Views

Peer layout and components (`resources/views/components/`):
`peer-layout.blade.php`, `peer-user-area.blade.php`, `peer-nav.blade.php`, `peer-card.blade.php`, `peer-empty-state.blade.php`, `peer-status-pill.blade.php`, `peer-subject-pill.blade.php`, `peer-mentor-card.blade.php`, `peer-avatar.blade.php`, `peer-alert.blade.php`, `peer-report-modal.blade.php`, `peer-pagination.blade.php`.

Student pages (`resources/views/peer/`):
`landing.blade.php`, `guidelines.blade.php`, `onboarding.blade.php`, `overview.blade.php`, `profile/index.blade.php`, `profile/edit.blade.php`, `mentors/index.blade.php`, `mentors/show.blade.php`, `mentoring/index.blade.php`, `sessions/show.blade.php`, `mentor/apply.blade.php`, `mentor/application.blade.php`, `mentor/availability.blade.php`, `mentor/mentees.blade.php`, `groups/index.blade.php`, `groups/create.blade.php`, `groups/show.blade.php`, `questions/index.blade.php`, `questions/create.blade.php`, `questions/show.blade.php`, `resources/index.blade.php`, `achievements/index.blade.php`, `certificates/show.blade.php`, `certificates/verify.blade.php`, `notifications/index.blade.php`, `partials/*`.

Admin pages (`resources/views/admin/peer/`):
`dashboard.blade.php`, `students/index.blade.php`, `students/show.blade.php`, `applications/index.blade.php`, `applications/show.blade.php`, `mentors/index.blade.php`, `schools/index.blade.php`, `schools/requests.blade.php`, `catalog/index.blade.php`, `sessions/index.blade.php`, `sessions/show.blade.php`, `groups/index.blade.php`, `questions/index.blade.php`, `reports/index.blade.php`, `reports/show.blade.php`, `rewards/index.blade.php`, `settings/index.blade.php`, `audit/index.blade.php`, `partials/*`.

### 3.10 Migrations, seeders, factories, tests, docs

Migrations: 42 files, grouped by phase (see §8). Names use the `2026_11_18_` prefix and are additive.

Seeders: `RegionSeeder` (16 official regions), `AcademicProgrammeSeeder`, `PeerSubjectSeeder` (Core Maths, Further Maths, Physics, Chemistry, Biology, Economics), `PeerPointRuleSeeder`, `PeerBadgeSeeder`, `PeerSettingsSeeder`, `PeerLearningReferenceSeeder` (orchestrator; **no fake users or schools**).

Import command: `app/Console/Commands/ImportSchools.php` (`peer:import-schools {csv}`) with validation, duplicate detection and dry-run. Schools remain admin-managed; the CSV is a convenience, not a hardcoded list.

Factories (`database/factories/Peer/`): `RegionFactory`, `SchoolFactory`, `AcademicProgrammeFactory`, `PeerProfileFactory`, `MentorApplicationFactory`, `MentoringRequestFactory`, `MentoringSessionFactory`, `StudyGroupFactory`, `QuestionFactory`, `AnswerFactory`, `ReportFactory`, `BadgeFactory`.

Tests (`tests/Feature/PeerLearning/`): `OnboardingTest`, `GuardianConsentTest`, `SchoolVerificationTest`, `MentorApplicationTest`, `MentorDiscoveryTest`, `MentoringRequestTest`, `MentoringSessionTest`, `StudyGroupTest`, `QuestionAnswerTest`, `RewardsTest`, `SafeguardingTest`, `AuthorizationTest`, `AdminPeerTest`, `CertificateVerificationTest`, `PeerSmokeTest`.

Unit tests (`tests/Unit/Peer/`): `MatchingScoreTest`, `ContentGuardTest`, `AgePolicyTest`, `PointRuleTest`, `CertificateNumberTest`.

Docs (`docs/peer-learning/`): this plan, `SAFEGUARDING.md`, `DATA_PROTECTION.md`, `ADMIN_RUNBOOK.md`, `DEPLOYMENT.md`.

---

## 4. Existing files that need modification

| File | Change | Purpose / risk |
|---|---|---|
| `routes/web.php` | Add `require __DIR__.'/peer-learning.php';` | Registers the module. Additive; no existing route changes. |
| `bootstrap/app.php` | Add aliases `peer.enrolled`, `peer.active`, `peer.mentor` | Enforces enrolment/status server-side. Low risk. |
| `app/Models/User.php` | Add `peerProfile()`, `mentorSubjects()`, `mentoringRequestsSent/Received()`, `sessionsAsMentor/Mentee()`, `badges()`, `certificates()` relationships; optionally `routeNotificationForMail` unchanged | No fillable/schema changes. Low risk. |
| `app/Models/CurriculumSubject.php` | Add `$fillable`, `scopeActive()`, relationships to levels and peer subjects | Model is currently empty; safe. Existing raw DB queries in `GameQuestionGenerator` are unaffected. |
| `app/Providers/AppServiceProvider.php` | Register peer rate limiters; optionally `Relation::morphMap()` for peer report/comment types | Additive. Watch for morph map collisions — use explicit class strings or a dedicated map. |
| `routes/console.php` | Schedule `peer:expire-requests`, `peer:remind-sessions`, `peer:auto-complete-sessions`, `peer:expire-invites` | Additive; requires the scheduler to run in production. |
| `resources/views/components/site-page.blade.php` | Add “Peer Learning” to nav and footer Learn column | Discoverability. **Risk:** nav crowding at 980px; test and adjust breakpoint/spacing. |
| `resources/views/dashboard.blade.php` | Add a Peer Learning card linking to `/peer-learning` | Entry point from the existing student dashboard. Low risk. |
| `resources/views/layouts/admin.blade.php` | Add “Peer Learning” nav link (and active state) | Admin access. Must remain responsive. |
| `resources/views/games/index.blade.php` | Optional: add “Peer Learning” to the games nav and a study-group/game link | Integration. Larger file; only add nav/item, do not alter game logic. |
| `.env.example` | Add optional `PEER_*` settings (age minimum, allowlist) if config needs env overrides | Document only; no secrets. |

**Files deliberately not changed:** `PhoneAuthController`, `routes/auth.php`, `AdminMiddleware`, `EnsurePhoneVerified`, `GameQuestionGenerator`, game controllers, checkout/orders, AI tutor. Peer Learning must not alter existing auth or product behaviour.

---

## 5. Proposed routes and access permissions

### 5.1 Middleware layers

1. `auth` — existing session authentication.
2. `phone.verified` — existing verified-phone gate for student features.
3. `peer.enrolled` — profile exists and onboarding complete; otherwise redirect to `/peer-learning/join`.
4. `peer.active` — participation status is active; pending consent redirects to consent, suspended/restricted shows a notice.
5. `peer.mentor` — mentor-only management routes.
6. Named throttles — `peer-request`, `peer-message`, `peer-post`, `peer-report`, `peer-application`, `peer-invite`, `peer-certificate-verify`.
7. Admin routes — existing `admin` middleware plus policies with `before()` admin override.

### 5.2 Public routes

| Method | URI | Name | Purpose |
|---|---|---|---|
| GET | `/peer-learning` | `peer.landing` | Public landing page: purpose, eligibility, safeguarding, join CTA |
| GET | `/peer-learning/guidelines` | `peer.guidelines` | Conduct, safeguarding and data-protection summary |
| GET | `/peer-learning/certificates/verify/{token}` | `peer.certificates.verify` | Public certificate verification (name, type, issue date only), throttled |

### 5.3 Student routes (auth + phone.verified)

Onboarding and profile:

| Method | URI | Name |
|---|---|---|
| GET/POST | `/peer-learning/join` | `peer.join`, `peer.join.store` |
| GET/POST | `/peer-learning/join/consent` | `peer.consent`, `peer.consent.store` |
| POST | `/peer-learning/school-requests` | `peer.school-requests.store` |
| GET | `/peer-learning/overview` | `peer.overview` |
| GET/PATCH | `/peer-learning/profile` | `peer.profile`, `peer.profile.update` |
| PATCH | `/peer-learning/profile/subjects` | `peer.profile.subjects` |
| GET | `/peer-learning/notifications` | `peer.notifications.index` |
| POST | `/peer-learning/notifications/read` | `peer.notifications.read` |

Mentor discovery and applications:

| Method | URI | Name |
|---|---|---|
| GET | `/peer-learning/mentors` | `peer.mentors.index` |
| GET | `/peer-learning/mentors/{handle}` | `peer.mentors.show` |
| GET/POST | `/peer-learning/mentor/apply` | `peer.mentor.apply`, `peer.mentor.apply.store` |
| GET | `/peer-learning/mentor/application` | `peer.mentor.application` |
| GET/PUT | `/peer-learning/mentor/availability` | `peer.mentor.availability`, `peer.mentor.availability.update` |
| GET | `/peer-learning/mentor/mentees` | `peer.mentor.mentees` |
| PATCH | `/peer-learning/mentor/accepting` | `peer.mentor.accepting` |

Mentoring:

| Method | URI | Name |
|---|---|---|
| POST | `/peer-learning/mentors/{mentor}/requests` | `peer.requests.store` |
| GET | `/peer-learning/mentoring` | `peer.mentoring.index` |
| PATCH | `/peer-learning/requests/{mentoringRequest}/accept` | `peer.requests.accept` |
| PATCH | `/peer-learning/requests/{mentoringRequest}/decline` | `peer.requests.decline` |
| PATCH | `/peer-learning/requests/{mentoringRequest}/cancel` | `peer.requests.cancel` |
| POST | `/peer-learning/relationships/{relationship}/sessions` | `peer.sessions.store` |
| GET | `/peer-learning/sessions/{session}` | `peer.sessions.show` |
| POST | `/peer-learning/sessions/{session}/messages` | `peer.sessions.messages.store` |
| PATCH | `/peer-learning/sessions/{session}/complete` | `peer.sessions.complete` |
| PATCH | `/peer-learning/sessions/{session}/confirm` | `peer.sessions.confirm` |
| PATCH | `/peer-learning/sessions/{session}/cancel` | `peer.sessions.cancel` |
| POST | `/peer-learning/sessions/{session}/feedback` | `peer.sessions.feedback.store` |
| POST | `/peer-learning/sessions/{session}/resources` | `peer.sessions.resources.store` |

Study groups:

| Method | URI | Name |
|---|---|---|
| GET | `/peer-learning/groups` | `peer.groups.index` |
| GET/POST | `/peer-learning/groups/create` | `peer.groups.create`, `peer.groups.store` |
| GET | `/peer-learning/groups/{group}` | `peer.groups.show` |
| POST | `/peer-learning/groups/{group}/join` | `peer.groups.join` |
| DELETE | `/peer-learning/groups/{group}/leave` | `peer.groups.leave` |
| POST | `/peer-learning/groups/{group}/posts` | `peer.groups.posts.store` |
| POST | `/peer-learning/groups/{group}/invites` | `peer.groups.invites.store` |
| GET | `/peer-learning/groups/join/{token}` | `peer.groups.invites.accept` |

Academic questions:

| Method | URI | Name |
|---|---|---|
| GET | `/peer-learning/questions` | `peer.questions.index` |
| GET/POST | `/peer-learning/questions/create` | `peer.questions.create`, `peer.questions.store` |
| GET | `/peer-learning/questions/{question}` | `peer.questions.show` |
| POST | `/peer-learning/questions/{question}/answers` | `peer.answers.store` |
| POST | `/peer-learning/answers/{answer}/helpful` | `peer.answers.helpful` |
| POST | `/peer-learning/answers/{answer}/accept` | `peer.answers.accept` |
| POST | `/peer-learning/comments` | `peer.comments.store` |

Resources, achievements, safety:

| Method | URI | Name |
|---|---|---|
| GET | `/peer-learning/resources` | `peer.resources.index` |
| GET | `/peer-learning/achievements` | `peer.achievements.index` |
| GET | `/peer-learning/certificates/{certificate}` | `peer.certificates.show` (owner only; print view) |
| POST | `/peer-learning/reports` | `peer.reports.store` |
| POST | `/peer-learning/blocks` | `peer.blocks.store` |
| DELETE | `/peer-learning/blocks/{blockedUser}` | `peer.blocks.destroy` |

### 5.4 Admin routes (prefix `/admin/peer-learning`, middleware `admin`)

Dashboard, students, mentor applications, mentors, schools and requests, catalog (subjects/programmes/regions), sessions, groups, questions, reports, rewards (rules/badges/certificates), settings, audit logs. Names: `admin.peer.dashboard`, `admin.peer.students.index/show`, `admin.peer.applications.index/show/review`, `admin.peer.mentors.index/suspend/revoke`, `admin.peer.schools.index/store/update/verify/requests`, `admin.peer.catalog.index`, `admin.peer.sessions.index/show`, `admin.peer.groups.index/moderate`, `admin.peer.questions.index/moderate`, `admin.peer.reports.index/show/resolve`, `admin.peer.rewards.index/rules.update/badges.store/certificates.store`, `admin.peer.settings.index/update`, `admin.peer.audit.index`.

### 5.5 Access matrix

| Capability | Guest | Phone unverified | Student (mentee) | Approved mentor | Teacher supporter | Suspended user | Admin |
|---|---|---|---|---|---|---|---|
| View landing/guidelines | Yes | Yes | Yes | Yes | Yes | Yes | Yes |
| Join / complete profile | No | No | Yes | Yes | Yes | No | No (admin separate) |
| Search mentors | No | No | Yes | Yes | Yes (view) | No | Yes |
| Send mentoring request | No | No | Yes | Yes | No | No | No |
| Accept/decline requests | No | No | No | Yes (own) | No | No | Via moderation only |
| View a session | No | No | Participant only | Participant only | No | No | Yes (oversight) |
| Post in session | No | No | Participant only | Participant only | No | No | No (monitor only) |
| Create/join groups | No | No | Yes | Yes | Join as supporter | No | Moderate |
| Post Q&A | No | No | Yes | Yes | Yes | No | Moderate |
| Report content | No | No | Yes | Yes | Yes | Yes (safety) | Yes |
| Mentor application | No | No | Yes (if eligible) | Already approved | No | No | Review |
| Admin panel | No | No | No | No | No | No | Yes |

Authorisation is enforced by policies on every write and on private reads. Admin navigation visibility is not a security control.

---

## 6. Proposed student and administrator workflows

### 6.1 Student onboarding

1. Student signs in with the existing phone account (or registers via existing phone OTP).
2. Opens `/peer-learning`, reads the purpose and safeguarding summary, selects **Join free**.
3. Completes one onboarding form in sections: display name/handle, school (search managed directory or request a new school), region (auto-filled from school), SHS level, academic programme, date of birth, subjects of interest, subjects needing help, optional mentoring availability.
4. If under 18: guardian name, relationship and contact are captured (encrypted); the student confirms guardian permission and accepts the conduct policy.
5. Server validates; creates `peer_profile` + subject rows + consent record in a transaction.
6. If guardian consent is required and not yet verified, `participation_status = pending_consent`; the student sees a restricted dashboard explaining next steps.
7. Once consent is recorded (self-declared with optional CalMathics verification), status becomes `active`.
8. Student lands on the Peer Learning overview. School verification can remain `unverified`; it does not block general participation but is required before mentor approval unless an admin overrides.

### 6.2 Mentor application and assessment

1. Eligible student opens **Become a mentor** (SHS 2/3 by default; configurable).
2. Selects subjects, writes motivation/academic strengths, sets availability, submits.
3. Application status `submitted`; a notification goes to admins.
4. Assessment:
   - If an active question pool exists for a subject, the student takes a timed, auto-scored quiz drawn from `game_questions` (pass mark configurable, default 70%).
   - If no pool exists, the subject is marked `assessment_pending` for manual review.
5. Admin reviews motivation, quiz score, school verification and any safeguarding flags. Admin approves or rejects **per subject**; no automatic approval.
6. Approval creates `peer_mentor_subjects` rows, sets `mentor_status = approved`, creates default availability, notifies the student, and optionally awards a “New Mentor” badge.
7. Suspension/revocation sets the subject/mentor status, pauses discovery, cancels future sessions with a reason, and records a moderation action and audit log.
8. Reapplication is allowed after a cooling-off period; attempts are recorded.

### 6.3 Mentee discovery, request and session

1. Mentee opens **Find a Mentor**, filters by subject, SHS level, programme, region, school, availability and rating. Cross-school mentors are shown by default; same-school results are deprioritised (not hidden) and can be filtered.
2. Matching ranks approved mentors by subject fit, availability overlap, level/programme fit, region, verified school, rating, responsiveness and current mentee load. Blocked, suspended and full mentors are excluded.
3. Mentee opens a public mentor card (display name, handle, school, level, subjects, rating, availability) and sends a request with subject, topic, message and preferred times.
4. Mentor accepts or declines. Acceptance runs in a transaction, checks capacity/blocks/duplicates, creates a relationship, and notifies the mentee.
5. Mentor or mentee schedules a session from the relationship, within availability, with a title and agenda.
6. At the session, participants use the structured session page and moderated message thread. No external links except an allowlist; contact details are blocked by `ContentGuard`.
7. Mentor marks the session complete; mentee confirms and leaves feedback. If the mentee does not respond within 72 hours and there is no dispute, a scheduled command auto-completes the session.
8. Points are awarded only after completion confirmation; badges and goals are evaluated. Either party can report a session, message or profile.

### 6.4 Study groups

1. Student creates a group with subject, name, description, objectives, visibility and member limit.
2. Owner invites via a shareable token link or by handle; invitations work across schools.
3. Members post discussions, announcements and resources. Owner/moderators can pin, hide or remove posts; every post is reportable.
4. Admin can archive/suspend a group, remove members and review reports. Group content is visible to members only (auth required even for public groups).

### 6.5 Academic questions and answers

1. Student posts a question under a subject and optional curriculum topic.
2. Other students answer; anyone can comment; the asker can mark one answer accepted and readers can mark answers helpful.
3. Helpful/accepted answers award points (capped and idempotent). Reported content is hidden from non-admins after a configurable threshold pending review.
4. Admin moderates questions, answers and comments, with audit records.

### 6.6 Rewards and recognition

- Points: completed and confirmed session, feedback, accepted answer, helpful answer, resolved question, consistent participation streaks.
- Badges: first session, 5/10/25 sessions, 10 helpful answers, 4.5+ rating, subject specialist, community builder.
- Certificates: mentor hours, outstanding peer mentor, participation. Issued by admin when criteria are met; verifiable via token; print-friendly HTML (no new PDF dependency).
- Leaderboards: computed from verified activity, with minimum-activity thresholds to avoid gaming. Admins can configure rules, caps and badge criteria.
- Rewards never depend on purchases or Toolkit ownership.

### 6.7 Administrator workflows

1. **Dashboard:** active students, approved mentors, pending applications, schools awaiting verification, open/urgent reports, sessions this week, groups, questions.
2. **Mentor applications:** filter, inspect profile/school/assessment, approve/reject per subject, add notes, notify.
3. **Schools:** create/edit/verify schools; review school requests and private evidence; bulk import via CSV with dry-run.
4. **Students/mentors:** view participation, sessions, reports; restrict messaging, suspend, reinstate; every action requires a reason and is audited.
5. **Moderation:** triage reports by priority, inspect content, hide/remove, warn/restrict/suspend, resolve with notes, notify reporter and subject where appropriate.
6. **Catalog:** manage regions, schools, programmes and subject availability.
7. **Rewards:** edit point rules and caps, manage badges, issue/revoke certificates.
8. **Settings:** age policy, consent version, request expiry, session limits, auto-hide threshold, feature toggles.
9. **Audit:** searchable immutable log of admin actions (actor, target, before/after, reason, time).

---

## 7. Security and safeguarding considerations

### 7.1 Identity and access

- Reuse existing authentication; no parallel credentials.
- Enforce `auth`, `phone.verified`, `peer.enrolled` and `peer.active` server-side.
- Policies for every model; admin override only via `before()` and `role === 'admin'`.
- Route-model binding plus ownership checks prevent IDOR (session IDs, request IDs, certificate IDs).
- Sessions are participant-only; admins have read-only oversight except moderation actions.
- Suspended/restricted accounts cannot send requests, messages, posts or reports; existing content remains for evidence.
- Login and OTP throttles already exist; keep them.

### 7.2 Communication safeguards

- No direct messaging, no phone/email/address display, no external contact details in profiles.
- `ContentGuard` rejects phone numbers, emails, social handles and non-allowlisted URLs in session messages, Q&A, group posts, bios and application text.
- Session threads are scoped to the session and visible to participants and admins for moderation.
- Every content item has a report action; every user can be blocked.
- Auto-hide after a configurable number of open reports, with admin review; repeated false reports are themselves reviewable.
- Session records are structured; no external meeting links in MVP.

### 7.3 Minors and consent

- Date of birth determines whether guardian consent is required. Recommended: **under 18 requires guardian consent**; minimum platform age configurable (proposed 12).
- Guardian name, relationship and contact are encrypted; only authorised admins can view them for verification.
- Consent version and timestamp are recorded; consent can be revoked, which suspends participation.
- Conduct and safeguarding policy acceptance is mandatory and versioned.
- School affiliation is recorded and can be verified independently of any teacher. Teacher approval is never required.
- Recommended governance: named safeguarding lead, incident escalation path, response SLAs, and periodic review of reports and mentor conduct.

### 7.4 Data protection (Ghana)

- Apply data minimisation: no address, no guardian details for adults, no public full names or contact details.
- Document lawful basis (consent/legitimate educational interest), purpose limitation, retention and data-subject request handling.
- Encrypt sensitive fields at rest; use private storage for verification evidence and signed, admin-only access.
- Hash IP addresses in audit/consent records where full IP is not required.
- Restrict admin exports; log access to sensitive records.
- Consider Ghana's Data Protection Act 2012 (Act 843), the Children's Act 1998 (Act 560), and GES child-protection expectations. Obtain legal review and complete a data-protection impact assessment before launch; register/notify the Data Protection Commission as advised. Do not claim legal certification solely from this implementation.

### 7.5 Application security

- CSRF protection remains on all POST/PATCH/DELETE routes.
- Mass-assignment protection via `$fillable` and Form Requests.
- Output escaping via Blade; no raw HTML in student content.
- Rate limits per user and per action; stricter for applications, requests, messages, reports and certificate verification.
- Database transactions and row locks for accept/complete/reward actions; idempotency keys for points and notifications.
- File uploads (school evidence only): MIME/size validation, random filenames, private disk, no public URLs.
- Audit logs are append-only through the application; no edit/delete routes.
- Security headers and HTTPS are handled at deployment; production already forces HTTPS in `AppServiceProvider`.
- Future hardening (not Phase 2): admin 2FA, WAF, dependency scanning, penetration test.

### 7.6 Privacy in UI and APIs

- Public mentor cards show display name/handle, school, level, subjects, rating and availability only.
- Certificate verification shows name, certificate type and issue date only.
- No student directory exposing phone numbers; discovery is mentor-only and opt-in.
- Notification contents avoid sensitive details; link into the platform instead.

---

## 8. Phased implementation plan

### Phase 2 — Core infrastructure (first implementation phase)

**Deliverables**

- Reference migrations: `regions`, `schools`, `academic_programmes`, `peer_settings`, `notifications`; add `is_active`/`sort_order` to `curriculum_subjects`.
- Core migrations: `peer_profiles`, `peer_guardian_consents`, `peer_subject_interests`, `peer_learning_needs`, `peer_school_requests`, `peer_blocks`.
- Enums, models, core policies and middleware.
- Public landing, guidelines, onboarding, consent, profile edit, overview shell.
- Peer layout with dedicated navigation and compact user area.
- Admin: schools, school requests, catalog, settings.
- Seeders for regions, programmes, subjects, settings; school CSV import command.
- Site nav/footer, dashboard card, admin nav links.

**Tests:** onboarding validation, under-18 consent gate, duplicate profile prevention, school request flow, profile ownership, subject sync, admin-only catalog, suspended account blocking, smoke pages.

**Exit criteria:** a student can join, complete a profile, see an adaptive empty overview; an admin can manage schools/subjects; all existing 73 tests still pass.

### Phase 3 — Mentoring functionality

**Deliverables**

- Mentor application, per-subject assessment, qualifications, availability.
- Mentor discovery with filters and documented matching score.
- Mentoring requests, relationships, sessions, participants, messages, feedback.
- Mentor dashboard sections and admin application queue.
- Notifications for requests/decisions/sessions.
- Rate limits and contact-detail blocking.

**Tests:** no automatic mentor approval; per-subject qualification; cross-school discovery; blocked/suspended mentors excluded; duplicate request prevention; accept/decline authorisation; capacity enforcement; participant-only session access; message content guard; session completion/confirmation; admin review.

**Exit criteria:** end-to-end request → accept → schedule → message → complete → feedback works between different schools; unauthorised access is denied.

### Phase 4 — Collaborative learning

**Deliverables**

- Study groups, memberships, invites, posts, comments, moderation hooks.
- Academic Q&A with answers, comments, accepted/helpful marks.
- Learning resources and session resource references; integration links to AI, Toolkit, games.
- Report/block entry points on all content (full moderation queue in Phase 5).

**Tests:** group creation/join/leave, invite expiry and cross-school use, member-only access, post authorisation, Q&A posting/answering, accepted/helpful authorisation, report creation, resource approval, blocked-user interaction prevention.

**Exit criteria:** students can collaborate across schools in groups and Q&A with reporting available on every item.

### Phase 5 — Rewards, moderation and administration

**Deliverables**

- Point rules/ledger, badges, certificates, leaderboards, learning goals and progress.
- Full report/moderation queue, moderation actions, audit logs.
- Complete admin dashboard, student/mentor management, session/group/question oversight.
- Certificate verification page, print view, scheduled commands.
- Admin runbook and data-protection documentation.

**Tests:** points idempotency and caps, no points for unconfirmed sessions, badge thresholds, certificate issuance/verification/revocation, report triage and resolution, suspension enforcement, audit immutability, admin-only access, leaderboard threshold.

**Exit criteria:** rewards reflect verified support; every administrative action is auditable; reported content can be handled end to end.

### Phase 6 — Testing and refinement

- Full Pest suite, authorization matrix and regression tests.
- Security review: IDOR, XSS, CSRF, mass assignment, rate limits, file uploads, privacy leakage.
- Mobile/tablet/desktop QA of all peer pages and the admin queue.
- Accessibility pass: labels, focus, contrast, keyboard navigation, reduced motion.
- Performance pass: indexes, eager loading, pagination, query review for discovery/leaderboards.
- Integration smoke: existing auth, phone verification, games, AI links, dashboard, admin.
- Staging deployment, data import dry-run, backup/rollback rehearsal, documentation sign-off.

**Deployment sequence:** backup → deploy code → `php artisan migrate --force` → reference seeders → create private storage directory → configure scheduler/queue → clear caches → smoke tests. Rollback: restore backup, redeploy previous release; migrations are additive and reversible where safe.

---

## 9. Potential conflicts with existing functionality

| Risk | Impact | Mitigation |
|---|---|---|
| Adding `is_active`/`sort_order` to `curriculum_subjects` | Game subject queries join this table | Add nullable/defaulted columns; existing queries filter by slug and are unaffected; test game generation. |
| Adding Physics/Chemistry/Biology/Economics to `curriculum_subjects` | `availableSubjects()` in `GameQuestionGenerator` may list subjects with no levels | It joins `curriculum_levels`, so subjects without levels do not appear in game flows. Verify with a regression test. |
| Site nav overcrowding | Poor layout at 980px with a ninth link | Test at 980/1100px; adjust breakpoint/spacing or shorten labels. |
| Admin nav modification | Responsive menu breakage | Add one link; test mobile drawer. |
| `phone.verified` redirects | Unverified users may bounce between registration/verification | Reuse the existing middleware unchanged; peer onboarding runs after verification; test the redirect chain. |
| Login redirects to `/games` | A student joining Peer Learning may land on games after login | Use `intended()` via auth middleware (already supported); no auth change. |
| Global `role` changes | Could break admin/teacher/games access | Do not add mentor/mentee roles to `users.role`; use `peer_profiles.mentor_status` and per-subject qualifications. |
| MySQL vs SQLite differences | Enum/JSON/unique-null behaviour differs in tests | Use strings + PHP enums, JSON columns, application-level uniqueness and idempotency keys. |
| No `notifications` table | Database notifications would fail | Add the standard migration; verify no future Breeze migration collision. |
| Scheduler not running in production | Reminders/auto-completion/expiry do not run | Add to deployment checklist; monitor scheduled tasks. |
| Timezone | Session reminders could be off | Store UTC; display `Africa/Accra`; test DST-free assumption. |
| `DatabaseSeeder` creates a test user | Running it in production would create fake data | Use a dedicated reference seeder; document `--class=PeerLearningReferenceSeeder`, never `db:seed` blindly. |
| School data accuracy | Inaccurate/duplicate schools undermine matching and verification | Admin-managed directory, CSV import with dry-run/dedupe, student school requests, periodic review. |
| Report auto-hide abuse | Malicious mass reporting could hide legitimate content | Threshold + admin review + reporter accountability + rate limits. |
| Admin capacity | Safeguarding queue could overwhelm a small team | SLA dashboard, priority triage, saved filters, optional scoped moderator capability later. |
| No PDF library | Certificates cannot be downloaded as PDF | Use print-friendly HTML and browser print; add PDF later only if required. |
| Unrestricted text fields | Contact details/leakage | `ContentGuard`, length limits, moderation, reporting, no attachments in messages. |
| Leaderboard gaming | Points without real support | Award only verified actions; daily caps; minimum thresholds; admin adjustments audited. |
| Performance of discovery/leaderboards | Slow queries as data grows | Composite indexes, eager loading, pagination, cached leaderboards, periodic query review. |
| Public certificate verification | Privacy exposure | Tokenised, minimal fields, rate-limited, revocable. |

---

## 10. Decisions requiring your approval

1. **School verification:** recommend a managed school directory plus optional evidence/code reviewed by CalMathics admins. No teacher approval. Unverified students may participate but cannot be approved as mentors without admin override. Approve?
2. **Guardian consent:** recommend mandatory guardian consent for under-18s before participation, with encrypted guardian details and optional admin verification. Minimum age proposed: 12. Approve?
3. **Mentor eligibility:** recommend SHS 2/3, verified school (or admin override), and subject assessment. Approve?
4. **Mentor assessment:** recommend auto-scored quiz from existing `game_questions` where a pool exists, with manual admin assessment as fallback and final admin approval always required. Approve?
5. **Subject master list:** recommend reusing `curriculum_subjects` and adding Physics, Chemistry, Biology, Economics. Approve?
6. **Teacher participation:** recommend a voluntary `teacher_supporter` profile limited to resources/Q&A/groups, with no approval power over mentors. Approve?
7. **Communication:** recommend in-platform structured session messages only for MVP, with contact-detail blocking and no external meeting links. Approve?
8. **Certificates:** recommend print-friendly HTML verification pages rather than adding a PDF package. Approve?
9. **Initial school data:** recommend an import command + CSV template, with student school requests until the list is loaded. Do you have an approved school list/CSV to import, or should CalMathics compile one?
10. **Implementation start:** approve Phase 2 only, then review before Phase 3. Confirm you want this staged approach rather than a single build.

---

## 11. Verification performed

- Inspected routes, middleware, controllers, models, migrations, seeders, factories, layouts, components, views, config, tests and brand tokens.
- Confirmed Laravel 12.69.2 and Pest 4.
- Ran the existing suite before any change: **73 passed, 299 assertions, 16.64s**.
- Confirmed dev database is MySQL (`.env`) and tests use SQLite `:memory:`.
- Confirmed no existing Peer Learning, policies, schools, regions, programmes, notifications or audit structures.
- No files were modified except this plan document.
- Not yet verified: browser/mobile rendering, production MySQL migration timing, and legal/data-protection review. These belong to Phases 2–6.

---

## 12. Recommended first implementation slice after approval

Phase 2A (smallest reviewable slice):

1. Reference migrations (`regions`, `schools`, `academic_programmes`), curriculum subject extension, `peer_settings`, `notifications`.
2. `peer_profiles`, guardian consent, interests/needs, school requests, blocks.
3. Enums, models, core policies, middleware aliases.
4. Seeders + school import command.
5. Public landing, guidelines, onboarding, consent, profile, overview shell, peer layout.
6. Admin schools/catalog/settings.
7. Tests and a full regression run.

This gives a working, secure onboarding and dashboard foundation before any mentoring workflow is added.
