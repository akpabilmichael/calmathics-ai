# CalMathics Peer Learning — Phase 6 Completion Report

**Status:** Phase 6 hardening and final verification complete.
**Date:** 18 November 2026
**Scope:** Security, authorisation, privacy, performance, responsive/accessibility review, final automated verification and deployment readiness.

---

## 1. Final delivery status

All six Peer Learning phases are implemented:

| Phase | Scope | Status |
|---|---|---|
| 1 | Inspection and implementation plan | Complete |
| 2 | Onboarding, consent, profiles, schools, catalog, public pages | Complete |
| 3 | Mentor applications, assessment, discovery, requests, sessions, messaging, moderation | Complete |
| 4 | Study groups, Q&A, comments, helpful marks, resources, moderation | Complete |
| 5 | Points, badges, certificates, leaderboards, goals, student/rewards admin, audit | Complete |
| 6 | Hardening, authorisation review, final tests and deployment notes | Complete |

The module reuses the existing CalMathics account, phone verification, admin middleware and curriculum subjects. It does not require Toolkit purchase, teacher approval or a separate account.

---

## 2. Security review

### 2.1 Authentication and route protection

| Area | Protection |
|---|---|
| Public landing, guidelines and certificate verification | No login; verification is throttled |
| Join and consent | `auth`, `phone.verified` |
| Profile, subjects, school request, school verification | `auth`, `phone.verified`, `peer.enrolled` |
| Overview, achievements, goals, certificates, notifications, mentoring, groups, Q&A, reports | `auth`, `phone.verified`, `peer.enrolled`, `peer.active` |
| All Peer Learning administration | `admin` middleware |
| Goal edit/delete | Policy: owner or administrator |
| Certificate view | Policy: owner or administrator |
| Session and group access | Existing participant/member policies and service checks |

Restricted or suspended students are blocked from active routes by `EnsurePeerActive`, and their future sessions are cancelled when an administrator restricts or suspends them.

### 2.2 Authorisation matrix

| Capability | Student | Mentor | Administrator | Public |
|---|---|---|---|---|
| View public Peer Learning pages | Yes | Yes | Yes | Yes |
| Verify a certificate token | Yes | Yes | Yes | Yes |
| Create/update/archive own goals | Owner only | Owner only | Yes | No |
| View a certificate | Owner only | Owner only | Yes | No |
| Issue/revoke certificates | No | No | Yes | No |
| Adjust points | No | No | Yes | No |
| Restrict/suspend/reinstate a student | No | No | Yes | No |
| Edit point rules and badges | No | No | Yes | No |
| View audit log | No | No | Yes | No |
| View another student’s private admin record | No | No | Yes | No |
| Accept an answer | Question asker only | Question asker only | Via moderation only | No |
| Mark an answer helpful | Not own answer | Not own answer | Yes, if policy allows | No |
| Post in a study group | Members only | Members only | Via moderation only | No |
| Report content | Active students | Active students | Yes | No |

### 2.3 Input validation and mass assignment

- All state-changing endpoints use Form Requests or explicit validation.
- Models use explicit `$fillable` lists.
- Point values, caps, badge thresholds, certificate dates and session counts are range-validated.
- Enums are validated with `Rule::enum()`.
- Administrative reasons are required for status changes, removals and point adjustments.
- Goal ownership is re-checked in the policy, not only by route binding.

### 2.4 CSRF, throttling and abuse controls

All state-changing routes use Laravel’s CSRF protection. Existing rate limits apply:

| Limiter | Limit |
|---|---|
| `peer-join` | 5 per hour |
| `peer-school-request` | 5 per day |
| `peer-verification` | 3 per day |
| `peer-application` | 3 per day |
| `peer-assessment` | 10 per hour |
| `peer-request` | 5 per day |
| `peer-session` | 20 per day |
| `peer-message` | 30 per minute |
| `peer-post` | 20 per day |
| `peer-report` | 10 per day |
| `peer-certificate-verify` | 30 per minute per IP |

Reward integrity controls:

- Idempotency keys prevent duplicate points for the same source action.
- Daily caps limit repeat awards.
- Inactive rules stop awards immediately.
- Badge awards are unique per student.
- Manual adjustments require an administrator and a reason.
- The ledger and audit log are append-only in the UI.

### 2.5 Privacy and safeguarding

- No student email or SMS notifications were added; notifications are database-only.
- Public certificate verification shows only public display name, certificate title, number, dates, session count and status.
- Evidence and school verification documents remain admin-only.
- Contact-detail blocking continues to apply to all student free-text fields.
- The certificate verification page does not expose account names, phone numbers or school documents.
- Audit IP addresses are stored as keyed HMAC hashes, not raw addresses.
- No new file-upload surface was introduced in Phase 5 or 6.

---

## 3. Performance and index review

### 3.1 Indexes added

Phase 5 tables include indexes for their main read patterns:

- `peer_point_rules`: active + key
- `peer_point_transactions`: user/time, rule/time, reference, unique idempotency key
- `peer_badges`: active + sort order
- `peer_badge_awards`: unique badge/user, user/time
- `peer_certificates`: unique certificate number and verification token, user/status, type/issued
- `peer_learning_goals`: user/status
- `peer_progress_events`: user/occurred, type/occurred

A follow-up migration adds:

- `peer_profiles.points_balance`
- `peer_profiles.sessions_completed`

These support the points and mentor leaderboards.

### 3.2 Query review

- Leaderboards are limited to ten active profiles.
- The achievements page uses eager loading for badge awards, subjects and recent activity.
- Point balances are denormalised for fast leaderboard reads.
- Certificate verification performs a single indexed token lookup.
- Admin lists paginate or limit results.
- The student certificate list is per-user and indexed.

### 3.3 Known scaling limits

- The achievements page performs several aggregate counts per request. This is acceptable for an SHS-scale cohort but should be cached if traffic grows substantially.
- All-time leaderboards are not partitioned by term or region.
- The certificate-issuance student dropdown is limited to 300 profiles. For a very large deployment, replace it with a search endpoint.
- No load or stress testing was performed in this environment.

---

## 4. Responsive and accessibility review

Static review completed:

- Peer pages use the existing CalMathics Peer Learning responsive grid and breakpoints.
- Achievement badges collapse from four columns to two on smaller screens.
- Certificate print view has dedicated print rules; the toolbar is hidden when printing.
- Verification details collapse to one column on small screens.
- Admin tables use the shared horizontal overflow wrapper.
- Progress bars include `role="progressbar"` and ARIA min/max/now values.
- Form controls have associated labels; destructive actions are labelled.
- Goal editing uses native `details`/`summary`, which is keyboard operable.
- Status is not conveyed by colour alone; pills include text labels.
- Mathematical content remains text-based where applicable; no Phase 5 page replaces notation with images.

**Not verified:** browser-based visual QA on physical desktop, tablet and mobile devices, and screen-reader testing. These remain manual pre-launch checks.

---

## 5. Automated verification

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
- **140 Peer Learning tests passed** across Phases 2–5 (559 assertions).
- All 7 Phase 5 migrations and the leaderboard index migration ran on MySQL.
- `PeerLearningReferenceSeeder` completed; 5 point rules and 10 badges are present.
- All Blade templates compiled successfully.
- Pint passed on all new and changed Phase 5 files.

Phase 5 tests cover:

- point awards, idempotency, daily caps and inactive rules
- automatic badge awards and duplicate prevention
- certificate issue, print view, public verification, revocation and ownership
- learning goal creation, editing, archiving, ownership and automatic progress
- achievements page and all leaderboards
- student suspension/reinstatement and future-session cancellation
- manual point adjustment, rewards administration and audit entries
- 403 responses for non-administrators

---

## 6. Deployment checklist

1. Back up the database and uploaded files.
2. Deploy the code.
3. Run:
   ```bash
   php artisan migrate --force
   php artisan db:seed --class=PeerLearningReferenceSeeder --force
   ```
4. Rebuild caches:
   ```bash
   php artisan view:clear
   php artisan view:cache
   php artisan route:clear
   php artisan route:cache
   ```
   If route caching conflicts with existing closure routes elsewhere in the application, use `php artisan route:clear` only.
5. Confirm the scheduler runs:
   - `peer:expire-requests`
   - `peer:auto-complete-sessions`
6. Verify queue workers if notifications are later queued. Phase 5 notifications use the database channel.
7. Smoke test:
   - onboard a student and complete guardian consent where required
   - verify a school and apply to mentor
   - confirm a session as mentor and mentee; check both points ledgers
   - open Achievements as both users
   - issue, print, verify and revoke a certificate
   - create a learning goal and confirm it progresses
   - restrict a student and confirm future sessions cancel
   - open the audit log and confirm the actions appear
8. Agree reward values, badge thresholds and certificate wording with the education team before launch.

### Rollback notes

- Phase 5 migrations implement `down()` methods and can be rolled back in reverse order.
- Rolling back deletes points, badges, certificates, goals and progress events. Export recognition data first if it has been used in production.
- There is no git repository in this checkout; take a file-level backup before deployment.

---

## 7. Residual risks and recommended follow-up

| Risk | Mitigation / follow-up |
|---|---|
| Students collude to confirm fake sessions for points | Session records, feedback, reports and admin audit exist; monitor anomalies and tune caps after pilot |
| Daily caps are points-based, not count-based | Document the rule for administrators; adjust caps if behaviour differs from intent |
| Public certificate page exposes display name | Expected for verification; confirm with management and keep tokens unguessable |
| No automatic certificate expiry | Administrators revoke certificates manually; add expiry only if policy requires it |
| No browser or screen-reader QA performed here | Complete manual desktop/tablet/mobile and accessibility checks before launch |
| No load testing | Profile achievements and leaderboards under realistic cohort volume |
| Student dropdown limited to 300 profiles | Add search/pagination if the cohort exceeds this |
| Points balance can diverge if the ledger is edited directly in the database | Restrict direct database access; the UI has no ledger edit route |

---

## 8. Conclusion

CalMathics Peer Learning is functionally complete across onboarding, mentoring, collaboration, recognition and administration. Automated verification passes, the database schema is applied on MySQL, seed data is installed, and Blade views compile. The remaining work is operational: browser QA, policy approval for reward/certificate wording, and monitoring during the pilot.
