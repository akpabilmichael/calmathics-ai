# CalMathics — Learning Resources Navigation and Public Discussions Update

**Date:** 19 November 2026
**Status:** Implemented and verified.

---

## 1. Learning Resources navigation

- Added a global **Learning Resources** page at `/learning-resources` (`route('learning-resources')`).
- The page features:
  - CalMathics AI
  - Learning Games
  - Peer Learning
- Added a **Learning Resources** dropdown to the main navbar with links to:
  - All learning resources
  - CalMathics AI
  - Games
  - Peer Learning
- Updated the navbar on the home page, static site pages, dashboard, AI tutor, games, profile and Peer Learning public pages.
- Added a **Learning Resources** section to the home page with three clickable cards.
- The page explains that one CalMathics account is used for all three resources.

## 2. One account

- Peer Learning continues to use the existing CalMathics account, phone verification and admin structure.
- The onboarding identity section no longer asks for a separate display name and handle entry. It uses the registered account name, with the public display name and handle generated automatically.
- Removed the optional availability and introduction section from onboarding to shorten the flow. Those details can still be edited later.
- CalMathics AI, games and Peer Learning all use the same signed-in account.

## 3. Peer Learning navigation

The Peer Learning navigation is now:

- Home
- Find a Mentor
- Be a Mentor
- Public Discussions
- My Mentoring
- Achievements
- My Profile

Removed:

- Overview tab
- Learning Resources tab
- Study Groups tab

The Peer Learning dashboard remains the post-login landing page but is no longer shown as an “Overview” tab.

Visiting `/peer-learning` while signed in redirects to:

- the Peer Learning dashboard for students with a profile
- the Peer Learning join page for signed-in users without a profile
- the Peer Learning admin dashboard for administrators

## 4. Peer Learning dashboard

The dashboard now focuses on the three main actions:

1. Find a Mentor
2. Be a Mentor
3. Public Discussions

It also shows compact points, session, active-mentor, upcoming-session and profile information. Long explanatory cards, learning-focus cards, tool cards and “coming next” content were removed.

## 5. Public Discussions

The old Academic Questions flow was replaced with a Quora-style Public Discussions feed.

- URL: `/peer-learning/public-discussions`
- Any authenticated, phone-verified CalMathics account can read and post in public discussions, even before joining Peer Learning.
- Students with a Peer Learning profile must still be active and not restricted.
- Users can post three kinds of content:
  - **Question**
  - **Thought**
  - **Motivation**
- The composer uses a single text box. There is no subject, topic or title form.
- The question title is generated from the post text for admin display.
- Any registered student can answer a question or reply to a thought/motivation post.
- Any registered student can **Agree** or **Disagree** with a reply.
  - Selecting the same option again removes the rating.
  - Switching from agree to disagree updates the same rating instead of adding a second vote.
- The question asker can also mark one answer as accepted. Only questions support accepted answers.
- Answers are sorted with accepted answers first, then by agreement count.
- Post authors can close or reopen their post.
- Reporting remains available for posts and replies.
- Admin moderation now labels this area **Public Discussions**.

### Quora-style interface

- Centered feed similar to Quora.
- Inline composer at the top of the feed.
- Type tabs for Question, Thought and Motivation.
- Feed cards with avatar, author, type, timestamp, body and optional picture.
- Filter tabs for All, Questions, Thoughts and Motivation.
- Search box.
- Share button copies the post link.
- Post detail page with question/thought header, picture, replies and agree/disagree controls.
- Reply composer directly on the post page.
- Mobile-friendly action rows and cards.

### Picture uploads

- Posts can include one JPG, PNG or WebP image up to 5 MB.
- A picture can be posted on its own, without text.
- A text or picture is required.
- Images are stored on the private local disk under `peer/discussions`.
- Images are served through an authenticated route:
  - `GET /peer-learning/public-discussions/{question}/image`
- Only signed-in users who can view the post can load its image.
- The composer shows a filename and image preview before posting.
- Admin moderation can view the uploaded picture.
- Invalid or non-image uploads are rejected.
- Non-image files are rejected.

### Database changes

| Change | Purpose |
|---|---|
| `peer_questions.curriculum_subject_id` made nullable | Public questions are not limited to a subject |
| `peer_questions.type` added | `question`, `thought` or `motivation` |
| `peer_questions.image_path` added | Private path to the uploaded picture |
| `peer_answers.disagree_count` added | Stores disagreement totals |
| `peer_answer_votes.value` added | `1` = agree, `-1` = disagree |

Existing votes are treated as agreements. Existing questions default to the `question` type.

## 6. Study groups removed

- Removed all student-facing study group routes, navigation, dashboard cards and references.
- Removed study group feature flags from settings.
- Deactivated the study-group badge and removed the group-post goal option from student goal creation.
- Removed study group statistics from the admin dashboard and admin navigation.
- Legacy group tables, models and admin moderation screens remain only so existing reports and historical data do not break. They are not linked from the student experience.

## 7. Verification

Commands run:

```bash
php artisan migrate --force
php artisan db:seed --class=PeerLearningReferenceSeeder --force
vendor/bin/pint <changed paths>
php artisan view:cache
vendor/bin/pest
```

Results:

- **215 tests passed, 883 assertions.**
- **Peer Learning suite:** all tests pass after updating the public discussion and navigation expectations.
- New migrations applied successfully on MySQL.
- Updated settings, point rules and badges seeded successfully.
- Blade templates compiled successfully.
- Pint passed on changed PHP files.

New and updated tests cover:

- asking a question without a subject
- sharing thoughts and motivation posts
- picture uploads, picture-only posts and non-image rejection
- feed filtering by post type
- non-enrolled CalMathics accounts asking and answering
- agree/disagree rating and rating removal
- rating your own answer is forbidden
- public discussion pages and inline composer
- global Learning Resources page
- home page Learning Resources section
- signed-in users redirected from the public Peer Learning landing page to their dashboard
- Peer Learning navigation no longer showing Overview, Learning Resources or Study Groups
- admin dashboard discussion statistics

## 8. Key files

### Added
- `resources/views/learning-resources.blade.php`
- `app/Enums/Peer/DiscussionType.php`
- `app/Http/Middleware/EnsurePeerDiscussionAccess.php`
- `database/migrations/2026_11_19_100001_make_peer_questions_subject_nullable.php`
- `database/migrations/2026_11_19_100002_add_rating_to_peer_answers.php`
- `database/migrations/2026_11_19_110001_add_type_and_image_to_peer_questions.php`

### Updated
- `routes/web.php`
- `routes/peer-learning.php`
- `bootstrap/app.php`
- `app/Http/Controllers/Peer/QuestionController.php`
- `app/Http/Controllers/Peer/LandingController.php`
- `app/Services/Peer/AcademicDiscussionService.php`
- `app/Models/Peer/Answer.php`
- `app/Models/Peer/AnswerVote.php`
- `app/Http/Requests/Peer/StoreQuestionRequest.php`
- `app/Http/Requests/Peer/StoreAnswerRequest.php`
- `app/Policies/Peer/AnswerPolicy.php`
- `resources/views/components/peer-layout.blade.php`
- `resources/views/peer/overview.blade.php`
- `resources/views/peer/questions/index.blade.php` (Quora-style feed and composer)
- `resources/views/peer/questions/show.blade.php` (post detail and replies)
- `resources/views/components/peer-layout.blade.php` (discussion feed styles)
- `resources/views/peer/onboarding.blade.php`
- `resources/views/components/site-page.blade.php`
- `resources/views/welcome.blade.php`
- `resources/views/ai-tutor.blade.php`
- `resources/views/games/index.blade.php`
- `resources/views/profile-enhanced.blade.php`
- `resources/views/components/peer-public-layout.blade.php`
- Admin Peer navigation, dashboard, settings and question labels
- `tests/Feature/PeerLearning/PeerSmokeTest.php`
- `tests/Feature/PeerLearning/AcademicQuestionTest.php`
- `tests/Feature/PeerLearning/AdminCollaborationTest.php`

## 9. Notes

- Public discussion questions are no longer tied to a curriculum subject.
- Mentoring remains subject-specific, because mentors are approved per subject.
- Existing study-group data is retained for audit and report history, but the feature is no longer available to students.
- The Learning Resources page is public; its AI, games and peer links send guests through the normal CalMathics sign-in flow.
