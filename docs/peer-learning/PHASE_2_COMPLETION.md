# CalMathics Peer Learning — Phase 2 Completion Report

**Status:** Phase 2 implemented and verified.
**Date:** 18 November 2026
**Scope:** Core infrastructure, onboarding, student profiles, school directory, school verification, consent, admin catalog/settings.

---

## 1. What was delivered

### 1.1 Database

Applied 14 additive migrations on the local MySQL database:

| Migration | Purpose |
|---|---|
| `2026_11_18_100001_create_regions_table` | Ghana's 16 regions |
| `2026_11_18_100002_create_schools_table` | Managed SHS directory |
| `2026_11_18_100003_create_academic_programmes_table` | SHS programmes |
| `2026_11_18_100004_add_peer_fields_to_curriculum_subjects_table` | `is_active`, `sort_order` on the existing subject table |
| `2026_11_18_100005_create_peer_settings_table` | Runtime policy/feature settings |
| `2026_11_18_100006_create_notifications_table` | Standard Laravel database notifications |
| `2026_11_18_100007_create_peer_profiles_table` | One participation profile per existing user |
| `2026_11_18_100008_create_peer_guardian_consents_table` | Encrypted guardian consent records |
| `2026_11_18_100009_create_peer_subject_interests_table` | Subjects a student is interested in |
| `2026_11_18_100010_create_peer_learning_needs_table` | Subjects/topics where help is needed |
| `2026_11_18_100011_create_peer_school_requests_table` | Requests for unlisted schools |
| `2026_11_18_100012_create_peer_school_verifications_table` | Private school-document verification workflow |
| `2026_11_18_100013_create_peer_blocks_table` | Student blocking foundation |
| `2026_11_18_100014_create_peer_audit_logs_table` | Admin action audit trail |

Reference data seeded:

- 16 regions
- 7 academic programmes
- 6 subjects: Core Mathematics, Further Mathematics, Physics, Chemistry, Biology, Economics
- Default Peer Learning settings

No existing tables were dropped or destructively altered. `users`, authentication, games, AI Tutor and orders were not changed structurally.

### 1.2 Student experience

- Public landing page at `/peer-learning` with the **Learn Together. Lift Others.** identity, eligibility, safety summary, subjects and FAQs.
- Public safety/conduct page at `/peer-learning/guidelines`.
- Onboarding at `/peer-learning/join`:
  - public display name and unique handle
  - managed school directory or unlisted-school request
  - region, SHS level, academic programme
  - encrypted date of birth
  - subjects of interest and subjects needing help
  - availability and short introduction
  - guardian consent for under-18s
  - conduct policy acceptance
- Guardian consent page for pending/incomplete consent.
- Adaptive overview at `/peer-learning/overview`:
  - student and teacher-supporter variants
  - school verification status
  - subject focus and next steps
  - profile summary, availability and safety guidance
  - future modules shown with non-clickable **Soon** labels (no dead links)
- Profile at `/peer-learning/profile` and edit at `/peer-learning/profile/edit`.
- School verification upload (JPG/PNG/PDF, max 2 MB, private storage).
- School request for unlisted schools.
- Learning resources page linking to CalMathics AI, games, Toolkit and programmes. No Toolkit ownership gate.
- Peer Learning is free; no payment, subscription or teacher approval is required.

### 1.3 Teacher participation

Teachers join through the existing account as `teacher_supporter` profiles. They do not need SHS level or guardian consent, do not approve mentors, and see a supporter-specific overview.

### 1.4 Administration

New admin section under `/admin/peer-learning`:

- Dashboard with participation, school, request and verification counts plus recent activity.
- School directory: create, edit, activate/deactivate, directory verification.
- School requests: approve (creates/reuses a school and links the requester) or reject with a required reason.
- School verification queue: inspect private evidence, approve/reject with notes.
- Catalog: manage subjects, programmes and regions (active state and sort order), add subjects/programmes.
- Settings: minimum age, guardian consent age, conduct version, mentee limit, request expiry, report threshold, mentor school-verification requirement, feature flags.
- Admin actions are written to `peer_audit_logs`.

Admin navigation includes a **Peer Learning** link and a dedicated sub-navigation.

### 1.5 Safeguarding and security built in

- Existing CalMathics authentication and phone verification reused; no second auth system.
- Existing `admin` middleware reused.
- Policies for profiles, guardian consent, school requests, school verifications and blocks.
- `peer.enrolled` and `peer.active` middleware gate participation server-side.
- No phone numbers, emails, addresses or guardian details shown to other students.
- Contact-detail/link guard rejects phone numbers, emails, social handles and non-CalMathics URLs in bios and school-request text.
- Guardian contact details and date of birth encrypted at rest.
- School evidence stored on the private `local` disk and served only to authorised admins.
- Admin actions audited with hashed IP.
- Rate limits added for joining, school requests, verification uploads and future peer actions.
- No unrestricted messaging exists in Phase 2.

---

## 2. New routes

### Public
- `GET /peer-learning` — `peer.landing`
- `GET /peer-learning/guidelines` — `peer.guidelines`

### Student (`auth` + `phone.verified`)
- `GET/POST /peer-learning/join` — `peer.join`, `peer.join.store`
- `GET/POST /peer-learning/join/consent` — `peer.consent.show`, `peer.consent.store`
- `GET /peer-learning/overview` — `peer.overview`
- `GET /peer-learning/profile` — `peer.profile`
- `GET/PATCH /peer-learning/profile` — `peer.profile.edit`, `peer.profile.update`
- `PATCH /peer-learning/profile/subjects` — `peer.profile.subjects`
- `POST /peer-learning/school-requests` — `peer.school-requests.store`
- `POST /peer-learning/school-verifications` — `peer.school-verifications.store`
- `GET /peer-learning/resources` — `peer.resources.index`

### Admin (`admin` middleware)
- `/admin/peer-learning` — `admin.peer.dashboard`
- `/admin/peer-learning/schools` (index, create, store, edit, update, verify)
- `/admin/peer-learning/school-requests` (index, review)
- `/admin/peer-learning/verifications` (index, review, evidence)
- `/admin/peer-learning/catalog` (index, subjects, programmes, regions)
- `/admin/peer-learning/settings` (index, update)

---

## 3. Key files added

### Data layer
- `app/Enums/Peer/` — 11 domain enums.
- `app/Casts/EncryptedDate.php`
- `app/Models/Region.php`, `School.php`, `AcademicProgramme.php`
- `app/Models/Peer/` — `PeerProfile`, `GuardianConsent`, `SubjectInterest`, `LearningNeed`, `SchoolRequest`, `SchoolVerification`, `Block`, `Setting`, `AuditLog`
- `database/migrations/2026_11_18_*` — 14 migrations
- `database/seeders/RegionSeeder.php`, `AcademicProgrammeSeeder.php`, `PeerSubjectSeeder.php`, `PeerSettingsSeeder.php`, `PeerLearningReferenceSeeder.php`
- `database/factories/` — reference and peer factories
- `app/Console/Commands/ImportSchools.php`

### Domain and security
- `app/Services/Peer/` — `PeerSettings`, `AgePolicy`, `AuditService`, `GuardianConsentService`, `PeerEnrollmentService`, `PeerProfileService`, `SchoolDirectoryService`
- `app/Support/Peer/` — `ContentGuard`, `PeerIdentity`
- `app/Rules/Peer/` — `SafePeerText`, `ValidHandle`, `MinimumAge`
- `app/Policies/Peer/` — 5 policies
- `app/Http/Middleware/EnsurePeerEnrolled.php`, `EnsurePeerActive.php`, `EnsurePeerMentor.php`
- `app/Http/Requests/Peer/`, `app/Http/Requests/Admin/Peer/`
- `app/Http/Controllers/Peer/`, `app/Http/Controllers/Admin/Peer/`
- `routes/peer-learning.php`
- `config/peer.php`

### UI
- `resources/views/components/peer-public-layout.blade.php`
- `resources/views/components/peer-layout.blade.php`
- `resources/views/peer/landing.blade.php`, `guidelines.blade.php`, `onboarding.blade.php`, `consent.blade.php`, `overview.blade.php`
- `resources/views/peer/profile/show.blade.php`, `edit.blade.php`
- `resources/views/peer/resources/index.blade.php`
- `resources/views/admin/peer/` — dashboard, schools, school requests, verifications, catalog, settings, sub-navigation

### Tests
- `tests/Feature/PeerLearning/OnboardingTest.php`
- `tests/Feature/PeerLearning/ConsentTest.php`
- `tests/Feature/PeerLearning/ProfileTest.php`
- `tests/Feature/PeerLearning/AdminPeerTest.php`
- `tests/Feature/PeerLearning/PeerSmokeTest.php`
- `tests/Feature/PeerLearning/ContentGuardTest.php`

### Documentation
- `docs/peer-learning/IMPLEMENTATION_PLAN.md`
- `docs/peer-learning/PHASE_2_COMPLETION.md`
- `docs/peer-learning/schools-template.csv`

---

## 4. Existing files changed

| File | Change |
|---|---|
| `routes/web.php` | Requires `routes/peer-learning.php` |
| `bootstrap/app.php` | Registers `peer.enrolled`, `peer.active`, `peer.mentor` aliases |
| `app/Providers/AppServiceProvider.php` | Registers peer policies and rate limiters |
| `app/Models/User.php` | Adds `peerProfile`, `peerSchoolRequests`, `peerSchoolVerifications` relationships |
| `app/Models/CurriculumSubject.php` | Adds fillable fields, casts, active/ordered scopes and peer relationships |
| `database/factories/UserFactory.php` | Adds `verified()`, `admin()`, `teacher()` states |
| `resources/views/components/site-page.blade.php` | Adds Peer Learning to nav/footer; adjusts nav breakpoint |
| `resources/views/welcome.blade.php` | Adds Peer Learning to home nav/footer; adds nav-only breakpoint |
| `resources/views/dashboard.blade.php` | Adds Peer Learning dashboard card |
| `resources/views/layouts/admin.blade.php` | Adds Peer Learning nav link, sub-nav and form styles |

No existing routes, auth rules, game logic, AI Tutor logic, checkout logic or order logic were altered.

---

## 5. Verification performed

Commands run:

```bash
php artisan migrate
php artisan db:seed --class=PeerLearningReferenceSeeder
vendor/bin/pint <peer-learning paths>
vendor/bin/pest --compact
```

Results:

- **128 tests passed, 505 assertions, ~31 seconds.**
- **55 Peer Learning tests passed, 206 assertions.**
- Migrations applied successfully on the local MySQL database.
- Reference seeders completed successfully.
- School CSV import dry-run tested:
  - Valid rows detected.
  - Duplicate rows skipped.
  - No records written in dry-run.

Coverage includes:

- Guest/unverified-phone gating.
- Adult and minor onboarding.
- Guardian consent enforcement and encryption.
- Minimum-age enforcement.
- Teacher supporter onboarding.
- Unlisted-school requests.
- Duplicate handle rejection.
- Contact-detail blocking.
- Pending-consent redirects.
- Profile ownership policies.
- School-change verification reset.
- Subject updates.
- Private verification upload and admin approval/rejection.
- Evidence access restricted to admins.
- Admin school CRUD and auditing.
- School request approval/rejection.
- Catalog management.
- Settings updates.
- All public/student/admin page rendering.

---

## 6. Deployment checklist

1. **Back up the database** before deploying.
2. Deploy the code.
3. Run `php artisan migrate --force`.
4. Run desired seeders:
   - `php artisan db:seed --class=PeerLearningReferenceSeeder`
   - This is idempotent for reference data and does not create fake users or schools.
5. Ensure `storage/app/private` is writable by the application.
6. Confirm `APP_KEY` is set; date of birth and guardian contact encryption depend on it.
7. Import the approved school list:
   ```bash
   php artisan peer:import-schools --dry-run path/to/schools.csv
   php artisan peer:import-schools path/to/schools.csv
   ```
8. Confirm the scheduler is running (future phases use it for reminders/expiry).
9. Clear and rebuild caches:
   ```bash
   php artisan config:clear
   php artisan route:clear
   php artisan view:clear
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
10. Smoke test:
    - `/peer-learning`
    - `/peer-learning/guidelines`
    - onboarding with a test verified student
    - `/admin/peer-learning`
11. Review the admin settings and set the conduct policy version and age thresholds.
12. Confirm a privacy notice and data-protection review are in place before inviting students.

---

## 7. Known limitations / intentionally deferred

- Mentor applications, assessment, discovery, requests, sessions and messaging are **Phase 3**.
- Study groups and academic Q&A are **Phase 4**.
- Points, badges, certificates, leaderboards and the full moderation queue are **Phase 5**.
- The peer navigation shows future sections as non-clickable **Soon** labels to avoid dead links. They become links when their phases ship.
- There is no admin UI yet for the audit log; records are already being written.
- There is no admin student-management screen yet; Phase 5 adds suspension/reinstatement workflows.
- The `notifications` table is ready, but Phase 2 does not yet emit student notifications.
- Certificates will use print-friendly HTML rather than adding a PDF dependency.
- The school directory is empty until CalMathics imports or creates schools. Students can request unlisted schools in the meantime.
- No real student data, fake testimonials or invented platform statistics were added.
- Mobile/browser visual QA still needs a human pass on real devices; automated tests verify rendering and behaviour, not visual polish.

---

## 8. Recommended next step

Review Phase 2 in the browser, import/approve the initial school list, and confirm the age/consent settings. Then approve **Phase 3: mentoring functionality** (applications, assessment, discovery, requests, sessions and safe in-platform communication).
