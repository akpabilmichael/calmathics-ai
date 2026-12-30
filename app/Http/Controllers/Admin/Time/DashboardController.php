<?php

namespace App\Http\Controllers\Admin\Time;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\Time\TimeReport;
use App\Models\Time\TimeSchoolProfile;
use App\Models\Time\TimeStudentAssessment;
use App\Models\Time\TimeTeacherAssessment;
use App\Models\Time\TimeTeacherParticipant;
use App\Models\Time\TimeTraining;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $teacherAssessments = TimeTeacherAssessment::query();
        $participants = TimeTeacherParticipant::query();
        $students = TimeStudentAssessment::query();

        $pre = (clone $teacherAssessments)->where('phase', 'pre')->count();
        $post = (clone $teacherAssessments)->where('phase', 'post')->count();
        $matched = (clone $participants)->where('match_status', 'matched')->count();

        $schoolCount = TimeSchoolProfile::query()->count();

        $schools = TimeSchoolProfile::query()
            ->with('school.region')
            ->withCount([
                'trainings',
            ])
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        $schoolIds = $schools->pluck('school_id');

        $teacherTotals = TimeTeacherParticipant::query()
            ->when($schoolIds->isNotEmpty(), fn ($query) => $query->whereIn('school_id', $schoolIds))
            ->selectRaw('school_id, count(*) as total')
            ->groupBy('school_id')
            ->pluck('total', 'school_id');

        $studentTotals = TimeStudentAssessment::query()
            ->selectRaw('school_id, count(*) as total')
            ->groupBy('school_id')
            ->pluck('total', 'school_id');

        return view('admin.time.dashboard', [
            'schoolCount' => $schoolCount,
            'teacherCount' => (clone $participants)->count(),
            'studentCount' => (clone $students)->count(),
            'trainingCount' => TimeTraining::query()->count(),
            'completedTrainings' => TimeTraining::query()->where('status', 'completed')->count(),
            'preCount' => $pre,
            'postCount' => $post,
            'matchedCount' => $matched,
            'preOnlyCount' => (clone $participants)->where('match_status', 'unmatched_pre')->count(),
            'postOnlyCount' => (clone $participants)->where('match_status', 'unmatched_post')->count(),
            'reportCount' => TimeReport::query()->count(),
            'finalisedReports' => TimeReport::query()->where('status', 'finalised')->count(),
            'schools' => $schools,
            'teacherTotals' => $teacherTotals,
            'studentTotals' => $studentTotals,
            'recentTrainings' => TimeTraining::query()
                ->with('school')
                ->orderByDesc('starts_at')
                ->limit(6)
                ->get(),
            'recentReports' => TimeReport::query()
                ->with('school')
                ->latest()
                ->limit(5)
                ->get(),
            'availableSchools' => School::query()->active()->count(),
        ]);
    }
}
