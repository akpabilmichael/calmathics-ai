# CalMathics TiME Assessment and Reporting Module

## 1. What this module does

The TiME module extends the existing CalMathics application with:

- Restricted school and training-session management.
- Online teacher pre-training and post-training questionnaires.
- Automatic participant-code generation and printable confirmation slips.
- Matched pre/post analysis using participant codes.
- Anonymous student paper-survey data entry, including CSV bulk import.
- School-level and programme-wide statistics.
- AI-assisted interpretation that explains — but never calculates — the verified results.
- Individual school reports and overall programme reports.
- PDF and DOCX report generation with CalMathics and partner branding.
- Partner logo management.

It reuses the existing CalMathics school directory, regions, academic programmes, authentication, admin layout and Anthropic integration.

---

## 2. Access and routes

### Public

| Route | Purpose |
|---|---|
| `GET /time` | TiME assessment home: alphabetical school dropdown |
| `GET /time/school/{school}` | School page showing open/closed pre- and post-assessment options |
| `GET /time/t/{token}` | Training-session page with pre/post links |
| `GET /time/teacher/pre-form.pdf` | Blank teacher pre-training questionnaire (TiME staff only) |
| `GET /time/teacher/pre-form.docx` | Blank teacher pre-training questionnaire (TiME staff only) |
| `GET /time/teacher/post-form.pdf` | Blank teacher post-training questionnaire (TiME staff only) |
| `GET /time/teacher/post-form.docx` | Blank teacher post-training questionnaire (TiME staff only) |
| `GET /time/teacher/pre` | Teacher pre-training questionnaire (after selecting an open school) |
| `POST /time/teacher/pre` | Submit pre-training questionnaire |
| `GET /time/teacher/confirmation/{code}` | Participant-code confirmation |
| `GET /time/teacher/confirmation/{code}/slip` | Printable confirmation slip |
| `GET /time/teacher/confirmation/{code}/slip.pdf` | PDF confirmation slip |
| `GET /time/teacher/post` | Post-training code lookup |
| `POST /time/teacher/post/lookup` | Find a post-training questionnaire |
| `POST /time/teacher/post/recover` | Recover a code from the same device/IP where exactly one code exists |
| `POST /time/teacher/post/unmatched` | Continue as an unmatched post-only response |
| `GET/POST /time/teacher/post/{code}` | Post-training questionnaire |
| `GET /time/student/paper-form` | Printable student paper questionnaire (TiME staff only) |
| `GET /time/student/paper-form.pdf` | PDF paper questionnaire (TiME staff only) |
| `GET /time/student/paper-form.docx` | DOCX paper questionnaire (TiME staff only) |

Public forms are rate-limited with the `time-submit` and `time-lookup` limiters. The limits are deliberately generous because teachers often complete questionnaires on the same school network.

The student paper questionnaire is not public. It is available only to administrators and coordinators through `time.access`, and is linked from the TiME student-assessment screens.

The assessment home lists registered TiME schools in an alphabetical dropdown and does not show questionnaire questions. A teacher selects a school first. The school page then shows the pre- and post-assessment options with red/green open/closed indicators. Closed options explain that the assessment is not open and, for post-training, that the training may not yet have taken place.

Teacher training materials are not public. Blank pre/post questionnaires are available only to administrators and coordinators under the Teacher assessments tab; participants only see the online forms.

### Admin / coordinator

All routes are under `/admin/time` and protected by the `time.access` middleware.

| Area | Routes |
|---|---|
| Dashboard | `admin.time.dashboard` |
| Schools | `admin.time.schools.*` |
| Training sessions | `admin.time.trainings.*` |
| Teacher assessments | `admin.time.teachers.*` |
| Student assessments | `admin.time.students.*` |
| Sample batches | `admin.time.students.batches*` |
| Reports | `admin.time.reports.*` |
| Partner logos | `admin.time.partners.*` (admin only) |
| Coordinators | `admin.time.coordinators.*` (admin only) |

Administrators and coordinators can access TiME. Partner-logo and coordinator management are restricted to administrators. Coordinators are redirected to the TiME dashboard after staff login.

---

## 3. Database tables

| Table | Purpose |
|---|---|
| `time_school_profiles` | TiME participation record linked to an existing `schools` row, including school logo and pre/post assessment open-close controls |
| `time_trainings` | Training sessions, monitoring targets and public link token. “Teachers who fully participated” is calculated from teachers who submitted both questionnaires. |
| `time_teacher_participants` | Anonymous teacher participant, unique participant code and hashed device IP for code recovery |
| `time_teacher_assessments` | One pre or post questionnaire per participant |
| `time_student_batches` | Paper-sample batch by school, programme, level and date |
| `time_student_assessments` | Anonymous student response and 25 competency ratings |
| `time_practical_observations` | Separate future observed-competency records |
| `time_partners` | Partner names and uploaded logos |
| `time_reports` | Report settings, report style, frozen data snapshot, AI sections, finalisation and file paths |

### Assessment availability

Each school has independent **pre-training** and **post-training** open/close controls. Only administrators and coordinators can change them, from the school create/edit screens or directly from the school list.

- A teacher cannot submit the pre-training questionnaire while the school's pre-assessment is closed.
- A teacher cannot open or submit the post-training questionnaire while the school's post-assessment is closed.
- Training links show the current open/closed state for their school.
- Open assessments use green indicators; closed assessments use red indicators.
- Only open schools appear in the public teacher school selectors.
- Selecting a school from the assessment home reveals its pre/post options only when the relevant assessment is open.
- When the post-training assessment is closed, the feedback explains that the training may not yet have taken place and asks the teacher to contact the facilitator or programme coordinator.
- A school can be removed from the TiME programme from the school list. This removes its TiME profile and logo but keeps the shared school directory record and historical assessment data.

### School logos

Each TiME school can upload a logo (PNG, JPG or WebP, up to 2 MB). The logo is stored on the public disk under `time/schools` and appears on that school's report cover alongside the CalMathics brand and selected partner logos.

### Key integrity rules

- `time_teacher_participants.participant_code` is unique.
- `time_teacher_assessments` is unique on `(participant_id, phase)`.
- `time_student_assessments.response_code` is unique.
- CSV imports use `(batch_id, row_hash)` to skip duplicate rows.
- Teacher matching is never inferred from names; it uses the participant code only.

---

## 4. Instrument definitions

`config/time.php` is the single source of truth for:

- The **11 teacher competency areas**.
- The **25 student competency areas**.
- Calculator model labels.
- Experience, access and WASSCE bands.
- Agreement, familiarity and confidence scales.
- Training evaluation scales.
- Instrument version.

Forms, validation, analysis and reports read from this file, so the eleven teacher areas and twenty-five student areas stay consistent.

> The post-training brief says “eight” calculator competency familiarity statements, but the pre-training brief and the consistency requirement specify eleven. The implementation uses **eleven in both** questionnaires.

Student confidence uses a five-point scale: Not confident, Slightly confident, Moderately confident, Confident, Very confident.

---

## 5. Teacher assessment flow

1. A training session is created and receives a public token and shareable link.
2. The teacher opens the pre-training form on a phone or computer.
3. On submission:
   - A participant is created.
   - A unique code such as `OPO-26-0007-K4M2` is generated, starting with the first three letters of the school name.
   - The pre-training assessment is stored.
4. The confirmation page displays the code prominently, with copy, screenshot guidance, print and PDF slip options.
5. The post-training form asks for the code, school and optional session.
6. A valid code creates a matched post-training assessment.
7. If the code is lost, the teacher can try **Recover my participant code** from the post-training lookup. This works only when exactly one code was created from the same device/IP for that school. Otherwise the teacher can continue as an explicitly flagged **unmatched post-only** response.
8. After a successful post-training submission, the confirmation page no longer asks the teacher to keep the code. It simply confirms submission and allows the teacher to close the page.

Participant codes begin with the first three letters of the school name, for example `OPO-26-0007-K4M2` for Opoku Ware SHS.

Matched, pre-only and post-only responses are distinguished throughout the dashboard, analysis and reports. Raw IP addresses are never stored; only a one-way hash is kept for recovery.

Administrators and coordinators can edit a participant's pre- and post-training responses from the teacher response screen. This editing works even when the school's assessments are closed.

Blank pre-training and post-training questionnaires can be downloaded as PDF or DOCX by administrators and coordinators under the Teacher assessments tab. PDF buttons use the orange/gold style and DOCX buttons use the blue style.

---

## 6. Student paper-survey flow

The student survey is paper-first.

- A blank paper questionnaire is available as HTML, PDF and DOCX. The competency-area column is given the majority of the table width so long competency statements remain readable.
- Coordinators enter completed forms individually in the TiME dashboard.
- Coordinators can also upload a CSV file. The file is validated and previewed before import.
- Each record receives an anonymous `STU-...` response code.
- No student names are collected.
- The student questionnaire measures reported access, experience and confidence.
- It does **not** treat correct mathematical answers as calculator competency.
- Future practical demonstrations can be recorded in `time_practical_observations` and are reported separately.

---

## 7. Analysis

`App\Services\Time\TimeStatisticsService` calculates:

- Counts, valid-response denominators, missing counts and percentages.
- Categorical response distributions.
- Means, medians and standard deviations for Likert items.
- Percentage familiar/confident (ratings 4–5).
- Matched pre/post means, change, and improved/declined/unchanged counts.
- School-level and programme-wide summaries.

Missing responses are reported, never imputed. Matched comparisons only include teachers with both questionnaires.

Reports freeze the calculated data in `time_reports.data_snapshot`, so a finalised report does not change when new responses arrive.

---

## 8. AI interpretation

`App\Services\Time\TimeInterpretationService` reuses the existing `App\Services\Anthropic` client.

- Laravel calculates every statistic first.
- The model receives aggregated statistics only, never individual records.
- The model must return structured sections through a tool schema.
- Each section contains key findings, interpretation, implications and recommendations.
- Coordinators can edit the sections before finalising.
- If the API is unavailable, a deterministic fallback is generated from the verified figures and marked as `fallback`.

The system prompt explicitly forbids inventing statistics, claiming causation, or conflating self-reported confidence with observed competency.

---

## 9. Reports and branding

Two report types:

- Individual school report.
- Overall TiME programme report.

Each report also has:

- **Report basis:** teacher assessment only, student assessment only, or both.
- **Report style:** technical or non-technical.

If a selected assessment has no responses for the school or period, its section is omitted automatically. For example, a school with zero student responses will not show a student findings section, even when “both” is selected.

Workflow:

1. Create report settings, including basis and style.
2. Generate the data snapshot.
3. Generate AI interpretation (or use the fallback).
4. Preview.
5. Review and edit.
6. Finalise (requires a data snapshot and an interpretation).
7. Download PDF or DOCX.
8. Delete the report and its generated files when it is no longer needed, including after finalisation.

The report contains:

- Cover with CalMathics branding, school logo, selected partner logos, report type, school, district/region, assessment period, report basis and style.
- Concise project rationale covering the importance of Mathematics and WASSCE, the international design of scientific calculators and the need for curriculum contextualisation, and the access/practice gaps that limit effective integration.
- Executive summary.
- Programme and assessment information.
- Response profile with matched/unmatched counts.
- Teacher findings and matched comparison, including teachers' written post-training comments.
- Student findings.
- Implementation monitoring.
- Key findings, interpretation, implications and recommendations.
- Recommended support, including the CalMathics Toolkit where relevant.
- Conclusion and data notes.

Programme objectives are supplied to the AI to shape the report but are not printed as a separate report section.

### Report interpretation style

- Findings and recommendations are expressed as percentages, with plain proportions such as “4 out of every 10 teachers” where useful.
- Positive agreement categories are combined into one direct statement, e.g. “86% of teachers agree the training was relevant” rather than listing Agree and Strongly Agree separately.
- The report avoids probability and hedging language such as “appears”, “seems”, “likely”, “probably” or “may suggest”.
- Recommendations include practical school follow-up actions, including selected actions suitable for Professional Learning Community (PLC) sessions.
- The CalMathics Toolkit is introduced subtly where the findings identify access, confidence or practice gaps.

### Technical and non-technical reports

- **Technical report:** includes the detailed distributions, competency tables, matched comparison table, monitoring session tables and full statistical detail.
- **Non-technical report:** explains the findings in plain language, keeps the headline figures and key charts, and focuses on what the results mean for teachers, students' learning and WASSCE preparation. Detailed statistical tables are omitted.

The AI prompt is adjusted for the selected style. Technical reports may use precise assessment language; non-technical reports must avoid statistical jargon and explain the practical meaning. The fallback interpretation also adapts to the selected style.

Both report styles include the CalMathics Toolkit recommendation where the findings show gaps in calculator access, confidence or classroom practice, and both feature teachers' written post-training comments.

PDF generation uses `barryvdh/laravel-dompdf`; DOCX generation uses `phpoffice/phpword`. Charts are generated as PNGs with GD so they render consistently in preview, PDF and DOCX.

Generated files:

- Reports: `storage/app/private/time/reports/{id}/report.pdf` and `report.docx`
- Charts: `storage/app/time/charts`
- Branding logo: `storage/app/time/branding`
- Partner logos: `storage/app/public/time/partners`

---

## 10. Setup requirements

### Composer packages

Installed with:

```bash
composer require barryvdh/laravel-dompdf phpoffice/phpword
```

### PHP extension

PHPWord requires `ext-zip`. In the local Laragon PHP 8.3 installation, `php_zip.dll` was present but disabled. The line `;extension=zip` in `php.ini` was changed to `extension=zip`. A backup was created at `php.ini.time-backup`.

Verify with:

```bash
php -r "var_dump(class_exists('ZipArchive'));"
```

### Database

```bash
php artisan migrate
```

### Storage

The existing `public/storage` junction is used for partner logos. Report and chart files use the private local disk.

---

## 11. Files created

### Configuration and routes

- `config/time.php`
- `routes/time.php`

### Migrations

- `database/migrations/2026_11_29_100001_create_time_schools_trainings_participants.php`
- `database/migrations/2026_11_29_100002_create_time_assessments.php`
- `database/migrations/2026_11_29_100003_create_time_partners_reports.php`
- `database/migrations/2026_11_30_100001_add_time_controls_logos_and_report_style.php`

### Models

- `app/Models/Time/TimeSchoolProfile.php`
- `app/Models/Time/TimeTraining.php`
- `app/Models/Time/TimeTeacherParticipant.php`
- `app/Models/Time/TimeTeacherAssessment.php`
- `app/Models/Time/TimeStudentBatch.php`
- `app/Models/Time/TimeStudentAssessment.php`
- `app/Models/Time/TimePracticalObservation.php`
- `app/Models/Time/TimePartner.php`
- `app/Models/Time/TimeReport.php`

### Middleware

- `app/Http/Middleware/EnsureTimeAccess.php`

### Public controllers

- `app/Http/Controllers/Time/LandingController.php`
- `app/Http/Controllers/Time/TeacherAssessmentController.php`
- `app/Http/Controllers/Time/TeacherPaperController.php`
- `app/Http/Controllers/Time/StudentPaperController.php`

### Admin controllers

- `app/Http/Controllers/Admin/Time/DashboardController.php`
- `app/Http/Controllers/Admin/Time/SchoolController.php`
- `app/Http/Controllers/Admin/Time/TrainingController.php`
- `app/Http/Controllers/Admin/Time/TeacherAssessmentController.php`
- `app/Http/Controllers/Admin/Time/StudentAssessmentController.php`
- `app/Http/Controllers/Admin/Time/ReportController.php`
- `app/Http/Controllers/Admin/Time/PartnerController.php`
- `app/Http/Controllers/Admin/Time/CoordinatorController.php`

### Services

- `app/Services/Time/ParticipantCodeService.php`
- `app/Services/Time/TimeStatisticsService.php`
- `app/Services/Time/TimeReportBuilder.php`
- `app/Services/Time/TimeChartService.php`
- `app/Services/Time/TimeInterpretationService.php`
- `app/Services/Time/TimePdfService.php`
- `app/Services/Time/TimeDocxService.php`
- `app/Services/Time/TimeBrandingService.php`
- `app/Services/Time/StudentPaperDocxService.php`
- `app/Services/Time/TeacherPaperDocxService.php`

### Views

- `resources/views/layouts/time.blade.php`
- `resources/views/time/landing.blade.php`
- `resources/views/time/school.blade.php`
- `resources/views/time/training.blade.php`
- `resources/views/time/teacher/pre.blade.php`
- `resources/views/time/teacher/post-lookup.blade.php`
- `resources/views/time/teacher/post.blade.php`
- `resources/views/time/teacher/confirmation.blade.php`
- `resources/views/time/teacher/slip.blade.php`
- `resources/views/time/teacher/paper.blade.php`
- `resources/views/time/teacher/partials/paper-competencies.blade.php`
- `resources/views/time/partials/teacher-competencies.blade.php`
- `resources/views/time/student/paper.blade.php`
- `resources/views/time/reports/document.blade.php`
- `resources/views/time/reports/partials/distribution-table.blade.php`
- `resources/views/time/reports/partials/competency-table.blade.php`
- `resources/views/time/reports/partials/comparison-table.blade.php`
- `resources/views/time/reports/partials/ai-block.blade.php`
- `resources/views/time/reports/partials/chart.blade.php`
- `resources/views/admin/time/partials/nav.blade.php`
- `resources/views/admin/time/dashboard.blade.php`
- `resources/views/admin/time/schools/index.blade.php`
- `resources/views/admin/time/schools/create.blade.php`
- `resources/views/admin/time/schools/edit.blade.php`
- `resources/views/admin/time/trainings/index.blade.php`
- `resources/views/admin/time/trainings/create.blade.php`
- `resources/views/admin/time/trainings/edit.blade.php`
- `resources/views/admin/time/trainings/show.blade.php`
- `resources/views/admin/time/teachers/index.blade.php`
- `resources/views/admin/time/teachers/show.blade.php`
- `resources/views/admin/time/teachers/edit.blade.php`
- `resources/views/admin/time/teachers/partials/competency-grid.blade.php`
- `resources/views/admin/time/students/index.blade.php`
- `resources/views/admin/time/students/create.blade.php`
- `resources/views/admin/time/students/edit.blade.php`
- `resources/views/admin/time/students/show.blade.php`
- `resources/views/admin/time/students/import.blade.php`
- `resources/views/admin/time/students/import-preview.blade.php`
- `resources/views/admin/time/students/batches.blade.php`
- `resources/views/admin/time/students/partials/form.blade.php`
- `resources/views/admin/time/reports/index.blade.php`
- `resources/views/admin/time/reports/create.blade.php`
- `resources/views/admin/time/reports/edit.blade.php`
- `resources/views/admin/time/reports/show.blade.php`
- `resources/views/admin/time/reports/partials/form.blade.php`
- `resources/views/admin/time/partners/index.blade.php`
- `resources/views/admin/time/coordinators/index.blade.php`

### Assets

- `public/css/time-admin.css`
- `public/js/time-validation.js`

### Tests

- `tests/Feature/Time/TimeAccessTest.php`
- `tests/Feature/Time/TeacherAssessmentTest.php`
- `tests/Feature/Time/StudentAssessmentTest.php`
- `tests/Feature/Time/ReportTest.php`
- `tests/Feature/Time/TimeAdminCrudTest.php`
- `tests/Feature/Time/TimeInterpretationTest.php`
- `tests/Feature/Time/TimeReportBrandingTest.php`
- `tests/Unit/Time/TimeStatisticsServiceTest.php`

---

## 12. Files modified

- `routes/web.php` — requires `routes/time.php`.
- `bootstrap/app.php` — registers the `time.access` middleware alias.
- `app/Providers/AppServiceProvider.php` — adds TiME rate limiters.
- `app/Models/User.php` — adds `isTimeManager()` and TiME report relationships.
- `resources/views/layouts/admin.blade.php` — loads TiME admin CSS, adds the TiME nav link, and hides admin-only links from coordinators.
- `resources/views/livewire/pages/auth/login.blade.php` — redirects coordinators to the TiME dashboard.
- `resources/views/programs.blade.php` — adds a link to the public TiME teacher assessment portal.
- `app/Models/School.php` — adds the `timeProfile` relationship.
- `resources/views/layouts/time.blade.php` — loads the shared validation script.
- `resources/views/layouts/admin.blade.php` — loads the shared validation script.
- `composer.json` / `composer.lock` — adds `barryvdh/laravel-dompdf` and `phpoffice/phpword`.
- Laragon `php.ini` — enables `extension=zip` (outside the repository).

No changes were made to games, the AI tutor, checkout, peer learning or other unrelated features.

---

## 13. Testing

Run the module tests:

```bash
vendor\bin\pest.bat tests/Feature/Time tests/Unit/Time
```

Run the full suite:

```bash
vendor\bin\pest.bat
```

The module tests cover:

- Admin/coordinator access and guest redirects.
- Pre-training participant-code generation and confirmation slip.
- Post-training matching and unmatched post-only responses.
- Invalid code lookup handling.
- Pre/post assessment open and closed controls.
- IP-based participant-code recovery.
- Student single entry and CSV import.
- Student paper questionnaire PDF and DOCX, with staff-only access.
- Blank teacher pre/post questionnaire PDF and DOCX downloads.
- Admin/coordinator editing of participant responses while assessments are closed.
- School-list assessment home and school-level open/closed feedback.
- Teacher comments, percentages, rationale and full-participation calculations in reports.
- Admin CRUD for schools, trainings, partners and coordinators, including school logos and assessment toggles.
- Report snapshot, preview, PDF, DOCX and fallback interpretation.
- Technical and non-technical report styles.
- Report basis selection and automatic omission of empty sections.
- Programme objectives supplied to the AI, toolkit recommendation and school-logo branding.
- Structured Anthropic tool-response parsing.
- Partner-logo selection on report covers.
- Distribution and matched-comparison statistics.

---

## 14. Known notes and future options

- New TiME school profiles default to **closed** for both pre- and post-training assessments. Open them from the school list or edit screen before inviting teachers.
- Existing school profiles created before the 30 November 2026 migration are also closed until an administrator or coordinator opens them.
- IP-based code recovery only returns a code when exactly one code was created from that device/IP for the selected school. This protects teachers on shared school networks.
- The student paper questionnaire is restricted to TiME staff and is no longer linked from the public portal.
- Coordinator access is role-wide. Per-school scoping can be added later with a coordinator-school pivot if required.
- Student practical observations are schema-ready and explicitly separated, but there is no observation data-entry screen yet.
- Report generation is synchronous. Very large programme reports may benefit from a queued job in future.
- The AI interpretation is always editable and should be reviewed by a coordinator before external publication.
- PDF/DOCX generation requires `ext-zip` for DOCX and GD for charts, both verified in the local environment.
