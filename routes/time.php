<?php

use App\Http\Controllers\Admin\Time\CoordinatorController as AdminCoordinatorController;
use App\Http\Controllers\Admin\Time\DashboardController as AdminTimeDashboardController;
use App\Http\Controllers\Admin\Time\PartnerController as AdminTimePartnerController;
use App\Http\Controllers\Admin\Time\ReportController as AdminTimeReportController;
use App\Http\Controllers\Admin\Time\SchoolController as AdminTimeSchoolController;
use App\Http\Controllers\Admin\Time\StudentAssessmentController as AdminTimeStudentController;
use App\Http\Controllers\Admin\Time\TeacherAssessmentController as AdminTimeTeacherController;
use App\Http\Controllers\Admin\Time\TrainingController as AdminTimeTrainingController;
use App\Http\Controllers\Time\LandingController;
use App\Http\Controllers\Time\StudentPaperController;
use App\Http\Controllers\Time\TeacherAssessmentController;
use App\Http\Controllers\Time\TeacherPaperController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| CalMathics TiME Assessment Portal
|--------------------------------------------------------------------------
|
| Teachers complete the pre-training and post-training questionnaires from
| phones or computers. Student surveys are primarily paper-based and are
| entered by coordinators inside the admin dashboard.
|
*/

Route::prefix('time')->name('time.')->group(function () {
    Route::get('/', [LandingController::class, 'index'])->name('landing');
    Route::get('/school', [LandingController::class, 'selectSchool'])->name('school.select');
    Route::get('/school/{school}', [LandingController::class, 'school'])->name('school');
    Route::get('/t/{token}', [LandingController::class, 'training'])->name('training.landing');

    Route::get('/teacher/pre', [TeacherAssessmentController::class, 'showPre'])->name('teacher.pre');
    Route::post('/teacher/pre', [TeacherAssessmentController::class, 'storePre'])
        ->middleware('throttle:time-submit')
        ->name('teacher.pre.store');

    Route::get('/teacher/confirmation/{participant}', [TeacherAssessmentController::class, 'confirmation'])
        ->name('teacher.confirmation');
    Route::get('/teacher/confirmation/{participant}/slip', [TeacherAssessmentController::class, 'slip'])
        ->name('teacher.slip');
    Route::get('/teacher/confirmation/{participant}/slip.pdf', [TeacherAssessmentController::class, 'slipPdf'])
        ->name('teacher.slip.pdf');

    Route::get('/teacher/post', [TeacherAssessmentController::class, 'showPostLookup'])->name('teacher.post.lookup');
    Route::post('/teacher/post/lookup', [TeacherAssessmentController::class, 'lookupPost'])
        ->middleware('throttle:time-lookup')
        ->name('teacher.post.find');
    Route::post('/teacher/post/recover', [TeacherAssessmentController::class, 'recoverCode'])
        ->middleware('throttle:time-lookup')
        ->name('teacher.post.recover');
    Route::post('/teacher/post/unmatched', [TeacherAssessmentController::class, 'storeUnmatchedPost'])
        ->middleware('throttle:time-submit')
        ->name('teacher.post.unmatched');
    Route::get('/teacher/post/{participant}', [TeacherAssessmentController::class, 'showPost'])->name('teacher.post');
    Route::post('/teacher/post/{participant}', [TeacherAssessmentController::class, 'storePost'])
        ->middleware('throttle:time-submit')
        ->name('teacher.post.store');

    Route::middleware('time.access')->group(function () {
        Route::get('/teacher/pre-form.pdf', [TeacherPaperController::class, 'prePdf'])->name('teacher.pre.pdf');
        Route::get('/teacher/pre-form.docx', [TeacherPaperController::class, 'preDocx'])->name('teacher.pre.docx');
        Route::get('/teacher/post-form.pdf', [TeacherPaperController::class, 'postPdf'])->name('teacher.post.pdf');
        Route::get('/teacher/post-form.docx', [TeacherPaperController::class, 'postDocx'])->name('teacher.post.docx');

        Route::get('/student/paper-form', [StudentPaperController::class, 'paperForm'])->name('student.paper');
        Route::get('/student/paper-form.pdf', [StudentPaperController::class, 'paperFormPdf'])->name('student.paper.pdf');
        Route::get('/student/paper-form.docx', [StudentPaperController::class, 'paperFormDocx'])->name('student.paper.docx');
    });
});

Route::prefix('admin/time')->name('admin.time.')->middleware(['time.access'])->group(function () {
    Route::get('/', [AdminTimeDashboardController::class, 'index'])->name('dashboard');

    Route::get('schools', [AdminTimeSchoolController::class, 'index'])->name('schools.index');
    Route::get('schools/create', [AdminTimeSchoolController::class, 'create'])->name('schools.create');
    Route::post('schools', [AdminTimeSchoolController::class, 'store'])->name('schools.store');
    Route::get('schools/{school}/edit', [AdminTimeSchoolController::class, 'edit'])->name('schools.edit');
    Route::put('schools/{school}', [AdminTimeSchoolController::class, 'update'])->name('schools.update');
    Route::patch('schools/{school}/assessment-status', [AdminTimeSchoolController::class, 'updateAssessmentStatus'])
        ->name('schools.assessment');
    Route::delete('schools/{school}', [AdminTimeSchoolController::class, 'destroy'])->name('schools.destroy');

    Route::get('trainings', [AdminTimeTrainingController::class, 'index'])->name('trainings.index');
    Route::get('trainings/create', [AdminTimeTrainingController::class, 'create'])->name('trainings.create');
    Route::post('trainings', [AdminTimeTrainingController::class, 'store'])->name('trainings.store');
    Route::get('trainings/{training}', [AdminTimeTrainingController::class, 'show'])->name('trainings.show');
    Route::get('trainings/{training}/edit', [AdminTimeTrainingController::class, 'edit'])->name('trainings.edit');
    Route::put('trainings/{training}', [AdminTimeTrainingController::class, 'update'])->name('trainings.update');

    Route::get('teachers/export', [AdminTimeTeacherController::class, 'export'])->name('teachers.export');
    Route::get('teachers', [AdminTimeTeacherController::class, 'index'])->name('teachers.index');
    Route::get('teachers/{participant}/edit', [AdminTimeTeacherController::class, 'edit'])->name('teachers.edit');
    Route::put('teachers/{participant}', [AdminTimeTeacherController::class, 'update'])->name('teachers.update');
    Route::get('teachers/{participant}', [AdminTimeTeacherController::class, 'show'])->name('teachers.show');

    Route::get('students/template', [AdminTimeStudentController::class, 'template'])->name('students.template');
    Route::get('students/import', [AdminTimeStudentController::class, 'import'])->name('students.import');
    Route::post('students/import/preview', [AdminTimeStudentController::class, 'importPreview'])->name('students.import.preview');
    Route::post('students/import', [AdminTimeStudentController::class, 'importStore'])->name('students.import.store');
    Route::get('students/batches', [AdminTimeStudentController::class, 'batches'])->name('students.batches');
    Route::post('students/batches', [AdminTimeStudentController::class, 'storeBatch'])->name('students.batches.store');
    Route::get('students', [AdminTimeStudentController::class, 'index'])->name('students.index');
    Route::get('students/create', [AdminTimeStudentController::class, 'create'])->name('students.create');
    Route::post('students', [AdminTimeStudentController::class, 'store'])->name('students.store');
    Route::get('students/{student}', [AdminTimeStudentController::class, 'show'])->name('students.show');
    Route::get('students/{student}/edit', [AdminTimeStudentController::class, 'edit'])->name('students.edit');
    Route::put('students/{student}', [AdminTimeStudentController::class, 'update'])->name('students.update');

    Route::get('reports', [AdminTimeReportController::class, 'index'])->name('reports.index');
    Route::get('reports/create', [AdminTimeReportController::class, 'create'])->name('reports.create');
    Route::post('reports', [AdminTimeReportController::class, 'store'])->name('reports.store');
    Route::get('reports/{report}', [AdminTimeReportController::class, 'show'])->name('reports.show');
    Route::get('reports/{report}/edit', [AdminTimeReportController::class, 'edit'])->name('reports.edit');
    Route::put('reports/{report}', [AdminTimeReportController::class, 'update'])->name('reports.update');
    Route::post('reports/{report}/snapshot', [AdminTimeReportController::class, 'snapshot'])->name('reports.snapshot');
    Route::post('reports/{report}/ai', [AdminTimeReportController::class, 'ai'])->name('reports.ai');
    Route::post('reports/{report}/ai/save', [AdminTimeReportController::class, 'saveAi'])->name('reports.ai.save');
    Route::get('reports/{report}/preview', [AdminTimeReportController::class, 'preview'])->name('reports.preview');
    Route::post('reports/{report}/finalise', [AdminTimeReportController::class, 'finalise'])->name('reports.finalise');
    Route::get('reports/{report}/pdf', [AdminTimeReportController::class, 'pdf'])->name('reports.pdf');
    Route::get('reports/{report}/docx', [AdminTimeReportController::class, 'docx'])->name('reports.docx');
    Route::delete('reports/{report}', [AdminTimeReportController::class, 'destroy'])->name('reports.destroy');

    Route::middleware('admin')->group(function () {
        Route::get('partners', [AdminTimePartnerController::class, 'index'])->name('partners.index');
        Route::post('partners', [AdminTimePartnerController::class, 'store'])->name('partners.store');
        Route::post('partners/{partner}', [AdminTimePartnerController::class, 'update'])->name('partners.update');
        Route::delete('partners/{partner}', [AdminTimePartnerController::class, 'destroy'])->name('partners.destroy');

        Route::get('coordinators', [AdminCoordinatorController::class, 'index'])->name('coordinators.index');
        Route::post('coordinators', [AdminCoordinatorController::class, 'store'])->name('coordinators.store');
        Route::patch('coordinators/{user}/revoke', [AdminCoordinatorController::class, 'revoke'])->name('coordinators.revoke');
    });
});
