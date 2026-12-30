<?php

namespace App\Http\Controllers\Admin\Time;

use App\Http\Controllers\Controller;
use App\Models\Region;
use App\Models\School;
use App\Models\Time\TimeSchoolProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SchoolController extends Controller
{
    public function index(Request $request): View
    {
        $query = TimeSchoolProfile::query()
            ->with(['school.region'])
            ->withCount('trainings');

        if ($request->filled('search')) {
            $term = $request->string('search')->toString();
            $query->whereHas('school', function ($query) use ($term) {
                $query->where('name', 'like', "%{$term}%")
                    ->orWhere('district', 'like', "%{$term}%");
            });
        }

        if ($request->filled('region')) {
            $query->whereHas('school', fn ($query) => $query->where('region_id', $request->integer('region')));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        return view('admin.time.schools.index', [
            'profiles' => $query->latest()->paginate(20)->withQueryString(),
            'regions' => Region::query()->active()->ordered()->get(),
        ]);
    }

    public function create(): View
    {
        $used = TimeSchoolProfile::query()->pluck('school_id');

        return view('admin.time.schools.create', [
            'schools' => School::query()->active()->whereNotIn('id', $used)->orderBy('name')->get(),
            'regions' => Region::query()->active()->ordered()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'school_id' => ['nullable', 'exists:schools,id'],
            'new_school_name' => ['nullable', 'string', 'max:255', 'required_without:school_id'],
            'region_id' => ['nullable', 'exists:regions,id', 'required_without:school_id'],
            'district' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['active', 'paused', 'completed'])],
            'pre_assessment_open' => ['nullable', 'boolean'],
            'post_assessment_open' => ['nullable', 'boolean'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'coordinator_name' => ['nullable', 'string', 'max:255'],
            'coordinator_phone' => ['nullable', 'string', 'max:30'],
            'coordinator_email' => ['nullable', 'email', 'max:255'],
            'enrolled_on' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:3000'],
        ]);

        $logoPath = $request->hasFile('logo')
            ? $request->file('logo')->store('time/schools', 'public')
            : null;

        $profile = DB::transaction(function () use ($data, $request, $logoPath) {
            if (filled($data['school_id'] ?? null)) {
                $school = School::query()->findOrFail($data['school_id']);
            } else {
                $school = School::query()
                    ->where('name', $data['new_school_name'])
                    ->where('region_id', $data['region_id'])
                    ->first();

                if (! $school) {
                    $school = School::create([
                        'name' => $data['new_school_name'],
                        'slug' => $this->uniqueSlug($data['new_school_name']),
                        'region_id' => $data['region_id'],
                        'district' => $data['district'] ?? null,
                        'is_active' => true,
                        'is_verified' => false,
                        'created_by' => $request->user()->id,
                    ]);
                }
            }

            if (TimeSchoolProfile::query()->where('school_id', $school->id)->exists()) {
                abort(422, 'This school is already part of the TiME programme.');
            }

            return TimeSchoolProfile::create([
                'school_id' => $school->id,
                'status' => $data['status'],
                'pre_assessment_open' => (bool) ($data['pre_assessment_open'] ?? false),
                'post_assessment_open' => (bool) ($data['post_assessment_open'] ?? false),
                'logo_path' => $logoPath,
                'coordinator_name' => $data['coordinator_name'] ?? null,
                'coordinator_phone' => $data['coordinator_phone'] ?? null,
                'coordinator_email' => $data['coordinator_email'] ?? null,
                'enrolled_on' => $data['enrolled_on'] ?? null,
                'notes' => $data['notes'] ?? null,
                'created_by' => $request->user()->id,
            ]);
        });

        return redirect()
            ->route('admin.time.schools.index')
            ->with('status', 'School added to the TiME programme: '.$profile->school->name.'.');
    }

    public function edit(TimeSchoolProfile $school): View
    {
        $school->load('school.region');

        return view('admin.time.schools.edit', [
            'profile' => $school,
            'regions' => Region::query()->active()->ordered()->get(),
        ]);
    }

    public function update(Request $request, TimeSchoolProfile $school): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'region_id' => ['nullable', 'exists:regions,id'],
            'district' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['active', 'paused', 'completed'])],
            'pre_assessment_open' => ['nullable', 'boolean'],
            'post_assessment_open' => ['nullable', 'boolean'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'coordinator_name' => ['nullable', 'string', 'max:255'],
            'coordinator_phone' => ['nullable', 'string', 'max:30'],
            'coordinator_email' => ['nullable', 'email', 'max:255'],
            'enrolled_on' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:3000'],
        ]);

        $logoPath = $school->logo_path;

        if ($request->hasFile('logo')) {
            if (filled($school->logo_path)) {
                Storage::disk('public')->delete($school->logo_path);
            }

            $logoPath = $request->file('logo')->store('time/schools', 'public');
        }

        DB::transaction(function () use ($data, $school, $logoPath) {
            $school->school->update([
                'name' => $data['name'],
                'region_id' => $data['region_id'] ?? null,
                'district' => $data['district'] ?? null,
            ]);

            $school->update([
                'status' => $data['status'],
                'pre_assessment_open' => (bool) ($data['pre_assessment_open'] ?? false),
                'post_assessment_open' => (bool) ($data['post_assessment_open'] ?? false),
                'logo_path' => $logoPath,
                'coordinator_name' => $data['coordinator_name'] ?? null,
                'coordinator_phone' => $data['coordinator_phone'] ?? null,
                'coordinator_email' => $data['coordinator_email'] ?? null,
                'enrolled_on' => $data['enrolled_on'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('admin.time.schools.index')
            ->with('status', 'TiME school updated.');
    }

    public function destroy(TimeSchoolProfile $school): RedirectResponse
    {
        $name = $school->school?->name ?? 'School';

        if (filled($school->logo_path)) {
            Storage::disk('public')->delete($school->logo_path);
        }

        $school->delete();

        return redirect()
            ->route('admin.time.schools.index')
            ->with('status', $name.' was removed from the TiME programme. Historical assessment records remain.');
    }

    public function updateAssessmentStatus(Request $request, TimeSchoolProfile $school): RedirectResponse
    {
        $data = $request->validate([
            'assessment' => ['required', Rule::in(['pre', 'post'])],
        ]);

        $field = $data['assessment'].'_assessment_open';
        $school->update([$field => ! $school->{$field}]);

        return back()->with(
            'status',
            ($school->{$field} ? 'Opened' : 'Closed').' the '.$data['assessment'].'-training assessment for '.$school->school?->name.'.'
        );
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'school';
        $slug = $base;
        $counter = 2;

        while (School::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
