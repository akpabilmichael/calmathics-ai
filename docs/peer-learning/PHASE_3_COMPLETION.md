# CalMathics Peer Learning — Phase 3 Completion Report

**Status:** Phase 3 implemented and verified.
**Date:** 18 November 2026
**Scope:** Mentor applications and assessment, availability, cross-school discovery, mentoring requests, structured sessions, moderated messaging, feedback, notifications and admin monitoring.

---

## 1. What was delivered

### 1.1 Mentor applications and assessment

- Students can apply from `/peer-learning/mentor/apply`.
- Application captures motivation, academic strengths, experience, up to three subjects and availability.
- Applications are never auto-approved.
- CalMathics reviews each subject separately.
- Where a `game_questions` pool exists for a subject, the applicant can take a short auto-scored assessment (10 questions, 70% pass mark, 30-minute session).
- Subjects without a question pool are marked for manual assessment.
- Passing a quiz still requires administrator approval.
- School verification is required before approval unless an administrator explicitly records an override.
- Mentor capabilities are stored per subject in `peer_mentor_subjects`; a student can be a mentor in one subject and a mentee in another.
- Mentor suspension, revocation and reinstatement are supported, with audit records and automatic cancellation of future sessions.

### 1.2 Availability and discovery

- Mentors and applicants can set weekly availability (days and time windows).
- Availability is stored in structured `peer_availability_slots`.
- `/peer-learning/mentors` supports filters for subject, region, school, programme, SHS level, availability day/time and free-text search.
- Cross-school mentors are prioritised by the matching score; “only other schools” is available as an explicit filter.
- Matching considers:
  - approved subject fit
  - cross-school diversity
  - region and programme
  - SHS level
  - availability overlap
  - verified school
  - rating
  - current mentee load
  - completed sessions
- Blocked, suspended, unapproved, paused and full mentors are excluded.
- Public mentor profiles show only safe information: display name, handle, school, region, level, programme, approved subjects, availability, rating and sessions completed.

### 1.3 Mentoring requests and relationships

- Students can send a request with subject, topic, message, preferred format and preferred times.
- Requests reject self-requests, blocked pairs, unapproved subjects, duplicate pending requests and existing active relationships.
- Mentors can accept or decline with an optional reason.
- Accepting a request creates a `peer_mentoring_relationships` record.
- Mentee capacity is enforced; a mentor cannot exceed `max_mentees`.
- Mentors can pause new requests.
- Mentees can cancel pending requests.
- Either participant can end an active relationship; future sessions are cancelled.

### 1.4 Structured sessions

- Participants can schedule a session with title, agenda, date/time, duration and format.
- Past times, unauthorised users and overlapping sessions are rejected.
- Sessions record mentor confirmation and mentee confirmation separately.
- A mentor marks a session complete after its start time; the mentee confirms it happened.
- A scheduled command auto-completes sessions where the mentor confirmed but the mentee did not respond within 72 hours.
- Mentees can leave a rating and comments after completion; ratings update the mentor’s rating average and count.
- Session messages are only available to session participants and administrators.
- Messages block phone numbers, emails, social handles and non-CalMathics links.
- Sessions and messages are reportable.

### 1.5 Notifications

Database notifications were added for:

- new mentor application (to administrators)
- mentor application decision
- mentoring request received
- mentoring request accepted/declined
- session scheduled
- session awaiting mentee confirmation
- session completed
- session cancelled
- report submitted (to administrators)
- moderated message

The Peer Learning header now includes an unread notification badge and a notifications page with mark-all-read.

### 1.6 Reporting and moderation

Although full rewards/moderation was planned for Phase 5, safe messaging required reporting in Phase 3. The following were added:

- `peer_reports` table and `Report` model.
- Reports on a user, a session or a session message.
- Reports are prioritised automatically for harassment and safety concerns.
- Duplicate open reports by the same reporter are prevented.
- Admin report queue and detail pages.
- Resolve/dismiss workflow with notes and audit records.
- Admins can hide session messages; participants no longer see hidden messages, and the sender is notified.
- Admin session monitoring shows all messages, participants, statuses and feedback.

---

## 2. New database tables

| Table | Purpose |
|---|---|
| `peer_mentor_applications` | One application per student with assessment and decision state |
| `peer_mentor_application_subjects` | Per-subject requested/assessed/approved status |
| `peer_mentor_subjects` | Approved mentor capabilities that drive discovery |
| `peer_availability_slots` | Structured weekly availability |
| `peer_mentoring_requests` | Mentee-to-mentor requests |
| `peer_mentoring_relationships` | Active mentoring relationships |
| `peer_mentoring_sessions` | Structured session records |
| `peer_session_participants` | Mentor/mentee participants and attendance |
| `peer_session_messages` | Moderated in-session messages |
| `peer_session_feedback` | Mentee/mentor feedback and ratings |
| `peer_reports` | Safeguarding and moderation reports |

Migrations applied successfully on the local MySQL database. One MySQL identifier-length issue was found and fixed by naming long foreign-key constraints explicitly.

---

## 3. New routes

### Student (`auth` + `phone.verified` + enrolled + active)

- `GET /peer-learning/mentors` — discovery
- `GET /peer-learning/mentors/{handle}` — mentor profile
- `POST /peer-learning/mentors/{handle}/requests` — send request
- `GET/POST /peer-learning/mentor/apply` — mentor application
- `GET /peer-learning/mentor/application` — application status
- `PATCH /peer-learning/mentor/application/{application}/withdraw`
- `GET/POST /peer-learning/mentor/application/{applicationSubject}/assessment`
- `GET/PUT /peer-learning/mentor/availability`
- `GET /peer-learning/mentor/mentees`
- `PATCH /peer-learning/mentor/accepting`
- `GET /peer-learning/mentoring` — mentoring hub
- `PATCH /peer-learning/requests/{mentoringRequest}/accept|decline|cancel`
- `PATCH /peer-learning/relationships/{relationship}/end`
- `POST /peer-learning/relationships/{relationship}/sessions`
- `GET /peer-learning/sessions/{session}`
- `POST /peer-learning/sessions/{session}/messages`
- `PATCH /peer-learning/sessions/{session}/complete|confirm|cancel`
- `POST /peer-learning/sessions/{session}/feedback`
- `POST /peer-learning/reports`
- `GET /peer-learning/notifications`
- `GET /peer-learning/notifications/{notification}/read`
- `POST /peer-learning/notifications/read-all`

### Admin (`admin` middleware)

- `GET /admin/peer-learning/applications`
- `GET /admin/peer-learning/applications/{application}`
- `PATCH /admin/peer-learning/applications/{application}/subjects/{applicationSubject}`
- `GET /admin/peer-learning/mentors`
- `PATCH /admin/peer-learning/mentors/{profile}/status`
- `GET /admin/peer-learning/sessions`
- `GET /admin/peer-learning/sessions/{session}`
- `PATCH /admin/peer-learning/sessions/{session}/messages/{message}/hide`
- `GET /admin/peer-learning/reports`
- `GET /admin/peer-learning/reports/{report}`
- `PATCH /admin/peer-learning/reports/{report}`

---

## 4. Key files added

### Domain
- `app/Enums/Peer/` — application, subject, request, relationship, session, report and role enums.
- `app/Models/Peer/` — mentor application, application subject, mentor subject, availability slot, request, relationship, session, participant, message, feedback and report models.
- `app/Services/Peer/MentorApplicationService.php`
- `app/Services/Peer/MentorAssessmentService.php`
- `app/Services/Peer/MentorAvailabilityService.php`
- `app/Services/Peer/MentorMatchingService.php`
- `app/Services/Peer/MentoringRequestService.php`
- `app/Services/Peer/MentoringSessionService.php`
- `app/Services/Peer/PeerReportService.php`
- `app/Notifications/Peer/` — 10 database notifications.
- `app/Policies/Peer/` — mentor application, request, relationship, session and report policies.
- `app/Console/Commands/ExpirePeerRequests.php`
- `app/Console/Commands/AutoCompletePeerSessions.php`

### HTTP
- `app/Http/Controllers/Peer/MentorDirectoryController.php`
- `app/Http/Controllers/Peer/MentorApplicationController.php`
- `app/Http/Controllers/Peer/MentorAvailabilityController.php`
- `app/Http/Controllers/Peer/MentorMenteesController.php`
- `app/Http/Controllers/Peer/MentoringController.php`
- `app/Http/Controllers/Peer/SessionController.php`
- `app/Http/Controllers/Peer/NotificationController.php`
- `app/Http/Controllers/Peer/ReportController.php`
- `app/Http/Controllers/Admin/Peer/MentorApplicationController.php`
- `app/Http/Controllers/Admin/Peer/MentorController.php`
- `app/Http/Controllers/Admin/Peer/SessionController.php`
- `app/Http/Controllers/Admin/Peer/ReportController.php`
- 11 new Form Requests under `app/Http/Requests/Peer/` and `app/Http/Requests/Admin/Peer/`.

### UI
- `resources/views/peer/mentors/index.blade.php`, `show.blade.php`
- `resources/views/peer/mentor/apply.blade.php`, `application.blade.php`, `assessment.blade.php`, `availability.blade.php`, `mentees.blade.php`
- `resources/views/peer/mentoring/index.blade.php`
- `resources/views/peer/sessions/show.blade.php`
- `resources/views/peer/notifications/index.blade.php`
- `resources/views/peer/partials/schedule-session-form.blade.php`, `pagination.blade.php`
- `resources/views/admin/peer/applications/index.blade.php`, `show.blade.php`
- `resources/views/admin/peer/mentors/index.blade.php`
- `resources/views/admin/peer/sessions/index.blade.php`, `show.blade.php`
- `resources/views/admin/peer/reports/index.blade.php`, `show.blade.php`

### Tests and support
- `tests/Feature/PeerLearning/MentorApplicationTest.php`
- `tests/Feature/PeerLearning/MentorDiscoveryTest.php`
- `tests/Feature/PeerLearning/MentoringWorkflowTest.php`
- `tests/Support/PeerScene.php`
- New factories for curriculum subjects, mentor applications, mentor subjects, availability, requests, relationships, sessions, messages and reports.

---

## 5. Existing files changed

| File | Change |
|---|---|
| `routes/peer-learning.php` | Phase 3 student and admin routes |
| `routes/console.php` | Hourly request expiry and session auto-completion |
| `app/Providers/AppServiceProvider.php` | Phase 3 policies and rate limiters |
| `app/Models/User.php` | Mentoring, notification and report relationships |
| `app/Models/Peer/PeerProfile.php` | Mentor application, subjects, availability, requests, relationships and sessions relationships |
| `app/Models/Peer/MentoringSession.php` | Participant/counterpart helpers |
| `app/Models/CurriculumSubject.php` | `HasFactory` for test factories |
| `resources/views/components/peer-layout.blade.php` | Enabled Mentor/My Mentoring navigation, notification bell, pagination and message styles |
| `resources/views/peer/overview.blade.php` | Mentoring cards, application status and upcoming sessions |
| `resources/views/peer/profile/show.blade.php` | Mentor status, approved subjects and availability |
| `resources/views/admin/peer/partials/nav.blade.php` | Applications, mentors, sessions and reports links |
| `resources/views/admin/peer/dashboard.blade.php` | Mentoring/report statistics and queues |

---

## 6. Verification

Commands run:

```bash
php artisan migrate
vendor/bin/pint <Phase 3 paths>
php artisan view:cache
php artisan view:clear
vendor/bin/pest --compact
```

Results:

- **168 tests passed, 650 assertions, ~44 seconds.**
- **95 Peer Learning tests passed** across Phase 2 and Phase 3.
- All Blade templates compile.
- All Phase 3 migrations applied successfully on MySQL.
- Discovery, applications, assessment, requests, sessions, messages, feedback, notifications, reporting, moderation and admin pages are covered by feature tests.

Security checks covered:

- Unapproved, suspended, paused, full and blocked mentors excluded from discovery.
- Non-participants cannot schedule or view sessions, post messages, confirm sessions or leave feedback.
- Mentees cannot accept requests or mark sessions complete on behalf of mentors.
- Contact details are blocked in session messages and requests.
- Admin-only review, suspension, session monitoring and report resolution.
- Private school evidence remains admin-only.
- Reports are participant-scoped and duplicate open reports are prevented.
- Admin actions are audited.

---

## 7. Deployment notes

1. Back up the database.
2. Deploy code and run `php artisan migrate --force`.
3. Ensure the scheduler runs:
   ```bash
   php artisan schedule:work   # local
   ```
   Production should run the Laravel scheduler every minute. The following run hourly:
   - `peer:expire-requests`
   - `peer:auto-complete-sessions`
4. No queue is required for Phase 3 notifications; they use the database channel.
5. Keep `APP_KEY` backed up. Date of birth and guardian contact encryption depend on it.
6. Confirm `storage/app/private` remains writable for school evidence.
7. Smoke test:
   - student application → admin review → discovery
   - request → accept → schedule → messages → complete → confirm → feedback
   - report a message → admin resolve/hide
8. Review the mentor assessment pass mark and school-verification override policy with CalMathics safeguarding.

---

## 8. Known limitations / deferred to later phases

- **Study groups and academic Q&A** are Phase 4.
- **Points, badges, leaderboards, certificates** are Phase 5. Sessions and ratings are recorded now, so rewards can be calculated later.
- **Group sessions:** the schema supports multiple participants, but the current UI creates one mentee participant per relationship. Full multi-mentee group scheduling is deferred.
- **Real-time messaging:** messages use standard POST/redirect, not websockets. The page can be refreshed; this is lightweight and reliable for the MVP.
- **Notifications:** database-only. No email or SMS to students, which is intentional for privacy and cost control.
- **Assessment pool:** automatic quizzes only work where enough `game_questions` exist (currently mainly Mathematics). Other subjects use manual assessment.
- **No external meeting links or contact sharing** by design.
- **Admin report actions** resolve/dismiss and can hide messages; broader account restrictions and content-removal workflows remain Phase 5.
- **No PDF certificates**; Phase 5 will use print-friendly HTML unless a PDF package is approved.

---

## 9. Recommended review before Phase 4

1. Apply/approve a test mentor and confirm discovery ranking and school filtering.
2. Send a request, accept it, schedule a session, exchange safe messages, complete/confirm and leave feedback.
3. Confirm the 72-hour auto-completion command behaviour in staging.
4. Report a message and resolve it from the admin queue.
5. Confirm the assessment fallback is understandable for subjects without a question pool.
6. Review the mentor capacity (`max_mentees`) and pass-mark defaults.

Once approved, Phase 4 will add **study groups, academic questions and answers, comments, helpful marks and learning-resource integration**.
