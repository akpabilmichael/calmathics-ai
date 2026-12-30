# CalMathics Peer Learning — Phase 4 Completion Report

**Status:** Phase 4 implemented and verified.
**Date:** 18 November 2026
**Scope:** Study groups, academic questions and answers, comments, helpful marks, learning resources and moderation of the new content.

---

## 1. What was delivered

### 1.1 Study groups

- Students can create subject-based study groups at `/peer-learning/groups/create`.
- Group details include name, subject, description, learning objectives, visibility, member limit and meeting schedule.
- Owners are automatically added as active members with the `owner` role.
- Public groups are discoverable; invite-only groups require a valid invitation.
- Students can join public groups, leave groups, and invite students from other schools using a shareable invitation link.
- Invitation links expire after 14 days or 10 uses.
- Group owners can pin, hide and restore posts; students see only visible posts.
- Group owners can archive their groups.
- Blocked students cannot join a group owned by the person who blocked them.
- Group member limits are enforced.
- Group posts and comments are supported; comments use the shared polymorphic comment system.
- Every group post and comment is reportable.
- CalMathics administrators can suspend, archive or reactivate groups and moderate posts/comments.

### 1.2 Academic questions and answers

- `/peer-learning/questions` supports subject, status, unanswered and text filters.
- Students can post a question with subject, title and body.
- Peers can answer; students cannot answer their own question.
- The asker can accept one answer; accepting marks the question resolved. The asker can also close and reopen a question.
- Other students can mark answers helpful; the mark toggles and the helpful count is updated.
- Answers and comments are supported.
- Questions, answers and comments are reportable.
- Administrators can hide/show questions, close/reopen questions, hide/show answers and hide/show comments.

### 1.3 Learning resources

- Administrators can create, edit, approve, activate and deactivate learning resources.
- Resource types include textbook, calculator, CalMathics AI, learning game, link and guidance.
- Resources can be linked to a subject.
- Only approved and active resources appear to students.
- The student resources page now displays curated resources alongside existing CalMathics AI, games and Toolkit links.
- Participants can attach approved resources to a mentoring session.
- Session resource references are visible on the session page.

### 1.4 Moderation and safeguarding

- Reports now support:
  - users
  - mentoring sessions
  - session messages
  - study groups
  - group posts
  - academic questions
  - answers
  - comments
- Group-specific reports require membership; users cannot report their own content.
- Duplicate open reports are prevented.
- Admin report pages render the new content types with links to the moderation screen.
- Group and question moderation actions are audited.
- Contact details remain blocked in all student free-text fields.

---

## 2. New database tables

| Table | Purpose |
|---|---|
| `peer_study_groups` | Study group records |
| `peer_study_group_members` | Membership, roles and statuses |
| `peer_study_group_invites` | Expiring, usage-limited invitation tokens |
| `peer_study_group_posts` | Group discussions, announcements and resource posts |
| `peer_questions` | Academic questions |
| `peer_answers` | Answers, accepted state and helpful counts |
| `peer_answer_votes` | One helpful vote per student per answer |
| `peer_comments` | Comments on answers and group posts |
| `peer_resources` | Admin-managed learning resources |
| `peer_session_resources` | Resources attached to mentoring sessions |

All 10 Phase 4 migrations applied successfully on the local MySQL database.

---

## 3. New routes

### Student

- `GET /peer-learning/groups`
- `GET/POST /peer-learning/groups/create`
- `GET /peer-learning/groups/{group}`
- `POST /peer-learning/groups/{group}/join`
- `DELETE /peer-learning/groups/{group}/leave`
- `POST /peer-learning/groups/{group}/posts`
- `POST /peer-learning/groups/{group}/invites`
- `PATCH /peer-learning/groups/{group}/posts/{post}/moderate`
- `PATCH /peer-learning/groups/{group}/archive`
- `GET/POST /peer-learning/groups/join/{token}`
- `GET /peer-learning/questions`
- `GET/POST /peer-learning/questions/create`
- `GET /peer-learning/questions/{question}`
- `POST /peer-learning/questions/{question}/answers`
- `PATCH /peer-learning/questions/{question}/answers/{answer}/accept`
- `POST /peer-learning/answers/{answer}/helpful`
- `PATCH /peer-learning/questions/{question}/status`
- `POST /peer-learning/comments`
- `POST /peer-learning/sessions/{session}/resources`

### Admin

- `GET /admin/peer-learning/groups`
- `GET /admin/peer-learning/groups/{group}`
- `PATCH /admin/peer-learning/groups/{group}/status`
- `PATCH /admin/peer-learning/groups/{group}/posts/{post}/moderate`
- `GET /admin/peer-learning/questions`
- `GET /admin/peer-learning/questions/{question}`
- `PATCH /admin/peer-learning/questions/{question}/moderate`
- `PATCH /admin/peer-learning/questions/{question}/answers/{answer}/moderate`
- `PATCH /admin/peer-learning/comments/{comment}/moderate`
- `GET/POST /admin/peer-learning/resources`
- `GET /admin/peer-learning/resources/create`
- `GET/PATCH /admin/peer-learning/resources/{resource}/edit`
- `PATCH /admin/peer-learning/resources/{resource}/toggle`

---

## 4. Key files added

### Domain
- `app/Enums/Peer/` — group visibility, group status, member role/status, post type, question status, content status, resource type.
- `app/Models/Peer/StudyGroup.php`
- `app/Models/Peer/StudyGroupMember.php`
- `app/Models/Peer/StudyGroupInvite.php`
- `app/Models/Peer/StudyGroupPost.php`
- `app/Models/Peer/Question.php`
- `app/Models/Peer/Answer.php`
- `app/Models/Peer/AnswerVote.php`
- `app/Models/Peer/Comment.php`
- `app/Models/Peer/Resource.php`
- `app/Models/Peer/SessionResource.php`
- `app/Services/Peer/StudyGroupService.php`
- `app/Services/Peer/AcademicDiscussionService.php`

### Policies
- `StudyGroupPolicy`, `StudyGroupPostPolicy`, `QuestionPolicy`, `AnswerPolicy`, `CommentPolicy`, `ResourcePolicy`.

### HTTP
- `app/Http/Controllers/Peer/StudyGroupController.php`
- `app/Http/Controllers/Peer/QuestionController.php`
- `app/Http/Controllers/Peer/CommentController.php`
- `app/Http/Controllers/Admin/Peer/StudyGroupController.php`
- `app/Http/Controllers/Admin/Peer/QuestionController.php`
- `app/Http/Controllers/Admin/Peer/ResourceController.php`
- 9 new Form Requests under `app/Http/Requests/Peer/` and `app/Http/Requests/Admin/Peer/`.

### Views
- `resources/views/peer/groups/index.blade.php`, `create.blade.php`, `show.blade.php`, `join.blade.php`
- `resources/views/peer/questions/index.blade.php`, `create.blade.php`, `show.blade.php`
- `resources/views/admin/peer/groups/index.blade.php`, `show.blade.php`
- `resources/views/admin/peer/questions/index.blade.php`, `show.blade.php`
- `resources/views/admin/peer/resources/index.blade.php`, `create.blade.php`, `edit.blade.php`
- Updated `resources/views/peer/resources/index.blade.php`
- Updated `resources/views/peer/sessions/show.blade.php`
- Updated `resources/views/admin/peer/reports/show.blade.php`

### Tests
- `tests/Feature/PeerLearning/StudyGroupTest.php`
- `tests/Feature/PeerLearning/AcademicQuestionTest.php`
- `tests/Feature/PeerLearning/LearningResourceTest.php`
- `tests/Feature/PeerLearning/AdminCollaborationTest.php`
- New factories for groups, group posts, questions, answers and resources.

---

## 5. Existing files changed

| File | Change |
|---|---|
| `routes/peer-learning.php` | Phase 4 group, question, comment, resource and admin routes |
| `app/Providers/AppServiceProvider.php` | Phase 4 policies registered |
| `app/Models/User.php` | Group, question, answer, comment and resource relationships |
| `app/Models/Peer/PeerProfile.php` | Group, question, answer and comment relationships |
| `app/Models/Peer/MentoringSession.php` | Session resource links |
| `app/Models/CurriculumSubject.php` | Groups, questions and resources relationships |
| `resources/views/components/peer-layout.blade.php` | Enabled Study Groups and Academic Questions navigation |
| `resources/views/peer/overview.blade.php` | Collaboration cards and enabled module links |
| `resources/views/admin/peer/partials/nav.blade.php` | Groups, questions and resources links |
| `resources/views/admin/peer/dashboard.blade.php` | Collaboration statistics and quick actions |
| `resources/views/admin/peer/reports/show.blade.php` | New reportable content types |

---

## 6. Verification

Commands run:

```bash
php artisan migrate
vendor/bin/pint <Phase 4 paths>
php artisan view:cache
php artisan view:clear
vendor/bin/pest --compact
```

Results:

- **194 tests passed, 757 assertions, ~44 seconds.**
- **121 Peer Learning tests passed** across Phases 2–4.
- All 10 Phase 4 migrations applied successfully on MySQL.
- All Blade templates compile.
- Group creation/join/leave, invite-only access, limits, blocking, posts, comments, reporting and admin moderation are covered.
- Question/answer creation, accepting, helpful marks, closing, comments and reporting are covered.
- Resource approval, visibility, session attachment and admin management are covered.
- Report rendering for group and question content is covered.

Security checks:

- Non-members cannot post in groups.
- Invite-only groups reject joins without a valid invitation.
- Group owners cannot leave their own group; they can archive it.
- Blocked students cannot join.
- Only the question asker can accept an answer.
- Students cannot answer their own question.
- Students cannot mark their own answer helpful.
- Hidden content is excluded from student views.
- Users cannot report their own content.
- Only approved/active resources are visible or attachable.
- Admin-only moderation routes use the existing `admin` middleware and audit records.

---

## 7. Deployment notes

1. Back up the database.
2. Deploy code and run `php artisan migrate --force`.
3. No new seeders are required for Phase 4.
4. Rebuild caches:
   ```bash
   php artisan view:clear
   php artisan view:cache
   php artisan route:clear
   php artisan route:cache
   ```
5. Create an initial set of learning resources from the admin panel. The student page also retains direct links to CalMathics AI, games, Toolkit and programmes.
6. Confirm the scheduler still runs:
   - `peer:expire-requests`
   - `peer:auto-complete-sessions`
7. Smoke test:
   - create a public group → join from another account → post → comment → report
   - create an invite-only group → generate invite → join from another account
   - ask a question → answer → accept → mark helpful → comment → report
   - create a resource → approve → view as student → attach to a session
   - moderate a group post/question/answer/comment from admin

---

## 8. Known limitations / deferred

- **Rewards, badges, certificates and leaderboards** are Phase 5. Accepted answers, helpful marks, sessions and group participation are recorded so rewards can be calculated later.
- **Comments are flat**, not threaded. This keeps moderation clear for the MVP.
- **No file uploads in groups or Q&A.** Students share text and approved resource links only, reducing safeguarding risk.
- **No real-time updates** for group posts or Q&A. Pages use standard POST/redirect and refresh.
- **Invitation links are token-based**, not direct email/SMS invitations, to avoid collecting or exposing contact details.
- **Group posts cannot be edited** after posting; they can be hidden/pinned. This preserves moderation evidence.
- **Resource attachments** are limited to admin-approved resources.
- **Admin group/question moderation is functional but intentionally compact**; richer reporting dashboards can follow in Phase 5.

---

## 9. Recommended review before Phase 5

1. Create both a public and an invite-only group; test joining and cross-school invites.
2. Post, comment, report and moderate group content.
3. Ask, answer, accept and mark helpful in the Q&A area.
4. Add and approve a resource; attach it to a mentoring session.
5. Verify mobile layouts for the new group and question pages.
6. Confirm the admin group/question/resource queues are understandable for moderators.

Once approved, Phase 5 will add **points, badges, certificates, leaderboards, learning goals/progress and the full rewards/moderation administration**.
