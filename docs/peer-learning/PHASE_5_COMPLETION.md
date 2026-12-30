# CalMathics Peer Learning — Phase 5 Completion Report

**Status:** Phase 5 implemented and verified.
**Date:** 18 November 2026
**Scope:** Points, badges, certificates, leaderboards, learning goals/progress, student administration, rewards administration and the audit log.

---

## 1. What was delivered

### 1.1 Points

- Points are driven by configurable rules in `peer_point_rules`, not hard-coded values.
- Default rules seed through `PeerPointRuleSeeder`:
  - completed mentoring session (mentor)
  - confirmed mentoring session (mentee)
  - session feedback
  - accepted answer
  - helpful answer
- Every award writes a `peer_point_transactions` ledger row and a `peer_progress_events` activity row.
- Each award uses a hashed idempotency key, so retries or double submits do not duplicate points.
- Optional daily caps are enforced per student and per rule.
- Inactive rules do not award points.
- The student profile `points_balance` is updated inside the same database transaction as the ledger row.
- Administrators can adjust points manually with a required reason; the adjustment is recorded against the administrator and written to the audit log.

### 1.2 Badge automation

- Badge criteria cover:
  - completed sessions
  - accepted answers
  - helpful marks
  - mentor rating (stored as rating × 10)
  - visible group posts
  - points balance
- `BadgeService::evaluate()` runs after points awards and group posts, and awards only newly qualified badges.
- A unique `(badge_id, user_id)` constraint prevents duplicate awards.
- Badge awards create a progress event and a database notification.
- Ten default badges seed through `PeerBadgeSeeder`.

### 1.3 Certificates

- Administrators can issue certificates for:
  - mentor hours/service
  - outstanding peer mentor
  - participation
- Each certificate receives:
  - a unique certificate number (`CM-PL-YYYY-XXXXXX`)
  - a random 48-character verification token
  - issue date, optional period and confirmed session count
  - a snapshot of display name and school in metadata
- Students can open a print-friendly HTML certificate and print/save it as a PDF from the browser. No PDF package was added.
- Certificate verification is public at `/peer-learning/certificates/verify/{token}` and rate-limited to 30 requests per minute per IP.
- Revoked certificates remain resolvable so the public page can state that the certificate is revoked rather than silently showing “not found”.
- Revocation requires a reason and is audited.

### 1.4 Learning goals and progress

- Students can create, edit and archive learning goals.
- Goal targets include:
  - completed mentoring sessions
  - accepted answers
  - questions asked
  - study group posts
  - custom progress
- Automatic progress is recalculated after session confirmation, feedback, answers, accepted answers, helpful marks and group posts.
- When a target is met, the goal becomes `achieved`, a progress event is written once and the student receives a database notification.
- Goals are private to the owner; administrators retain oversight access.

### 1.5 Achievements and leaderboards

- `/peer-learning/achievements` shows:
  - points, mentor sessions, learning sessions, subjects studied
  - study groups joined, accepted answers and helpful marks
  - badges earned and locked
  - certificates with status and print link
  - learning goals with progress bars
  - recent activity
  - top ten points leaders, mentor leaders and accepted-answer helpers
- Leaderboards include only active participation profiles and do not require Toolkit ownership.
- The student navigation now exposes Achievements; the old “Soon” card was removed from the overview.

### 1.6 Student administration

- Administrators can search and filter participation profiles by status.
- The student review page shows school, region, level/programme, verification, mentor status, points, sessions, ratings, approved mentor subjects, reports and recent admin actions.
- Administrators can restrict, suspend or reinstate a student with a required reason.
- Restriction/suspension cancels future scheduled sessions and notifies participants.
- The affected student receives a database notification explaining the status change and reason.

### 1.7 Rewards administration and audit

- Administrators can:
  - edit point-rule labels, points, daily caps and active state
  - create and edit badges
  - issue certificates
  - revoke certificates with a reason
  - see mentors who meet the practical certificate threshold
- Every reward and student administration action is written to `peer_audit_logs` with actor, action, target, before/after values and a hashed IP.
- The audit page supports filtering by action, administrator and date.
- Audit entries are read-only; no update or delete route exists.

### 1.8 Navigation and dashboards

- Peer student navigation: Achievements is active.
- Peer Learning admin sub-navigation: Students, Rewards and Audit log added.
- Admin dashboard: points awarded, certificates issued and restricted-account statistics added.
- Admin dashboard quick actions link to the new screens.

---

## 2. New database tables

| Table | Purpose |
|---|---|
| `peer_point_rules` | Configurable point values, caps and active state |
| `peer_point_transactions` | Idempotent points ledger |
| `peer_badges` | Badge catalog and criteria |
| `peer_badge_awards` | One award per badge per student |
| `peer_certificates` | Issued/revoked certificates and verification tokens |
| `peer_learning_goals` | Student goals, targets and progress |
| `peer_progress_events` | Activity and recognition history |

A follow-up migration adds indexes on `peer_profiles.points_balance` and `peer_profiles.sessions_completed` for leaderboard reads.

All 7 Phase 5 migrations and the leaderboard index migration applied successfully on the local MySQL database (`calmathics_v2`).

---

## 3. New routes

### Student

- `GET /peer-learning/achievements`
- `POST /peer-learning/goals`
- `PATCH /peer-learning/goals/{goal}`
- `DELETE /peer-learning/goals/{goal}`
- `GET /peer-learning/certificates/{certificate}`
- `GET /peer-learning/certificates/verify/{token}` (public, throttled)

### Admin

- `GET /admin/peer-learning/students`
- `GET /admin/peer-learning/students/{profile}`
- `PATCH /admin/peer-learning/students/{profile}/status`
- `POST /admin/peer-learning/students/{profile}/points`
- `GET /admin/peer-learning/rewards`
- `PATCH /admin/peer-learning/rewards/rules/{rule}`
- `POST /admin/peer-learning/rewards/badges`
- `PATCH /admin/peer-learning/rewards/badges/{badge}`
- `POST /admin/peer-learning/rewards/certificates`
- `PATCH /admin/peer-learning/rewards/certificates/{certificate}/revoke`
- `GET /admin/peer-learning/audit-logs`

---

## 4. Key files added

### Enums
- `BadgeCriteria`, `CertificateType`, `CertificateStatus`, `GoalStatus`, `GoalTargetType`, `ProgressEventType`.

### Models
- `PointRule`, `PointTransaction`, `Badge`, `BadgeAward`, `Certificate`, `LearningGoal`, `ProgressEvent`.

### Services
- `RewardService` — rules, idempotent awards, daily caps, manual adjustments.
- `BadgeService` — criteria evaluation, duplicate-safe awards, notifications.
- `CertificateService` — issuance, eligibility, verification, revocation.
- `LearningGoalService` — creation, updates, automatic progress and achievement.

### Notifications
- `BadgeAwarded`, `CertificateIssued`, `GoalAchieved`, `AccountRestricted`.

### Policies
- `LearningGoalPolicy`, `CertificatePolicy`.

### Form Requests
- Student: `StoreLearningGoalRequest`, `UpdateLearningGoalRequest`.
- Admin: `UpdatePointRuleRequest`, `StoreBadgeRequest`, `UpdateBadgeRequest`, `IssueCertificateRequest`, `UpdateStudentStatusRequest`, `AdjustPointsRequest`, `RevokeCertificateRequest`.

### HTTP
- `app/Http/Controllers/Peer/AchievementController.php`
- `app/Http/Controllers/Peer/LearningGoalController.php`
- `app/Http/Controllers/Peer/CertificateController.php`
- `app/Http/Controllers/Admin/Peer/RewardController.php`
- `app/Http/Controllers/Admin/Peer/StudentController.php`
- `app/Http/Controllers/Admin/Peer/AuditLogController.php`

### Views
- `resources/views/peer/achievements/index.blade.php`
- `resources/views/peer/certificates/show.blade.php`
- `resources/views/peer/certificates/verify.blade.php`
- `resources/views/admin/peer/students/index.blade.php`, `show.blade.php`
- `resources/views/admin/peer/rewards/index.blade.php`
- `resources/views/admin/peer/audit/index.blade.php`

### Seeders
- `PeerPointRuleSeeder`, `PeerBadgeSeeder`; both are called by `PeerLearningReferenceSeeder`.

### Tests
- `tests/Feature/PeerLearning/RewardsAndRecognitionTest.php` — 19 tests covering points, idempotency, caps, badges, certificates, verification, goals, leaderboards, suspension/reinstatement, rewards admin, audit and authorization.

---

## 5. Existing files changed

| File | Change |
|---|---|
| `app/Services/Peer/MentoringSessionService.php` | Session confirmation and feedback rewards; goal refresh; system cancellation for restricted users |
| `app/Services/Peer/AcademicDiscussionService.php` | Accepted answer and helpful mark rewards; goal refresh after questions, answers and accepted answers |
| `app/Services/Peer/StudyGroupService.php` | Badge evaluation and goal refresh after group posts |
| `app/Models/User.php` | Points, badge, certificate, goal and progress relationships |
| `app/Models/Peer/PeerProfile.php` | Recognition and progression relationships |
| `app/Providers/AppServiceProvider.php` | Policy registration |
| `routes/peer-learning.php` | Phase 5 student and admin routes |
| `resources/views/components/peer-layout.blade.php` | Achievements navigation and recognition CSS |
| `resources/views/peer/overview.blade.php` | Achievements card replaces the obsolete “Soon” card |
| `resources/views/admin/peer/partials/nav.blade.php` | Students, Rewards, Audit log |
| `resources/views/admin/peer/dashboard.blade.php` | Recognition statistics and quick actions |
| `app/Http/Controllers/Admin/Peer/DashboardController.php` | New dashboard statistics |

---

## 6. Verification

Commands run:

```bash
php artisan migrate --force
php artisan db:seed --class=PeerLearningReferenceSeeder --force
vendor/bin/pint <Phase 5 paths>
php artisan view:cache
vendor/bin/pest
```

Results:

- **213 tests passed, 858 assertions, ~58 seconds.**
- **140 Peer Learning tests passed** across Phases 2–5.
- Phase 5 migrations applied successfully on MySQL.
- Point and badge seeders ran successfully on MySQL.
- All Blade templates compile.
- Pint passed on all new and changed Phase 5 files.

Behaviour covered by tests:

- Session confirmation awards mentor and mentee points once.
- Duplicate reward calls are rejected by idempotency.
- Daily caps and inactive rules block awards.
- Badge awards are automatic and duplicate-safe.
- Certificate issue, print view, public verification, revocation and owner-only access.
- Unknown verification tokens render a safe “not found” page.
- Goal creation, editing, archiving and owner-only updates.
- Goal progress updates automatically after session confirmation.
- Achievements page renders points, badges, goals and all three leaderboards.
- Student suspension cancels future sessions and reinstatement restores participation.
- Manual point adjustments and point-rule changes are audited.
- Admin students, rewards and audit screens render; non-admins receive 403.

---

## 7. Security and integrity notes

- All student reward routes are inside `auth`, `phone.verified`, `peer.enrolled` and `peer.active`.
- All administration routes use the existing `admin` middleware.
- Goal updates and certificate views are authorised through policies.
- Public certificate verification exposes only the certificate holder’s public display name, certificate title, number, dates, session count and status.
- Verification tokens are random and unique; revoked certificates are clearly marked.
- Manual point adjustments require a reason and record the administrator.
- Reward ledger rows are append-only; the UI has no edit or delete action.
- Audit rows are append-only; the UI has no edit or delete action.
- Certificate issuance and revocation are audited.
- Notification links point only to internal Peer Learning pages.

---

## 8. Known limitations

- **Daily caps are measured in points**, not number of awards. For example, a rule worth 5 points with a cap of 5 can award once per day.
- **Certificates are not auto-issued.** Administrators review eligible mentors and issue them deliberately. This keeps recognition accountable.
- **Certificates are print-friendly HTML**, not stored PDFs. Students print or save as PDF in the browser.
- **Leaderboards are all-time top ten** and are not segmented by school, region or term.
- **Points balance is denormalised** on `peer_profiles` for fast leaderboard reads; the ledger remains the source of truth.
- **Badge descriptions are not editable from the table row**; the inline editor keeps the existing description. New badges can set one.
- **No real-time updates** for achievements or notifications.
- **No scheduled certificate expiry**; certificates remain valid until revoked.

---

## 9. Deployment notes

1. Back up the database.
2. Deploy code and run:
   ```bash
   php artisan migrate --force
   php artisan db:seed --class=PeerLearningReferenceSeeder --force
   ```
3. Rebuild caches:
   ```bash
   php artisan view:clear
   php artisan view:cache
   php artisan route:clear
   php artisan route:cache
   ```
4. Confirm the existing scheduler still runs `peer:expire-requests` and `peer:auto-complete-sessions`.
5. Smoke test as an administrator:
   - confirm a session and check both ledgers
   - open Achievements as the mentor and mentee
   - issue a certificate, open the print view, verify publicly, revoke it
   - restrict a student and confirm future sessions cancel
   - review the audit log
6. Confirm reward rules and badge thresholds with the education team before launch.
7. Confirm certificate wording and signatory details with CalMathics management before issuing real certificates.

---

## 10. Recommended Phase 6 checks

1. Browser QA of Achievements, certificate print, student admin and rewards admin on desktop, tablet and mobile.
2. Review reward values and caps against actual mentoring behaviour after a pilot.
3. Confirm the public verification page meets institutional and parental expectations.
4. Review audit retention and access policy with CalMathics administrators.
5. Load-test leaderboard and achievement queries once real student volume is available.
