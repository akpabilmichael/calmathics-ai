<?php

namespace App\Http\Controllers\Admin\Peer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Peer\StoreSchoolRequest;
use App\Http\Requests\Admin\Peer\UpdateSchoolRequest;
use App\Models\Region;
use App\Models\School;
use App\Services\Peer\AuditService;
use App\Services\Peer\SchoolDirectoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SchoolController extends Controller
{
    public function index(Request $request): View
    {
        $query = School::query()->with('region')->withCount('peerProfiles');

        if ($request->filled('search')) {
            $query->search($request->string('search')->toString());
        }

        if ($request->filled('region')) {
            $query->where('region_id', $request->integer('region'));
        }

        if ($request->filled('status')) {
            match ($request->string('status')->toString()) {
                'active' => $query->where('is_active', true),
                'inactive' => $query->where('is_active', false),
                'verified' => $query->where('is_verified', true),
                'unverified' => $query->where('is_verified', false),
                default => null,
            };
        }

        return view('admin.peer.schools.index', [
            'schools' => $query->orderBy('name')->paginate(20)->withQueryString(),
            'regions' => Region::query()->ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.peer.schools.create', [
            'regions' => Region::query()->active()->ordered()->get(),
        ]);
    }

    public function store(
        StoreSchoolRequest $request,
        SchoolDirectoryService $directory,
        AuditService $audit
    ): RedirectResponse {
        $school = $directory->create($request->validated(), $request->user()->id);

        $audit->log('school.created', $school, 'Created school '.$school->name, [], $school->only([
            'name', 'region_id', 'district', 'ownership', 'gender', 'is_active', 'is_verified',
        ]));

        return redirect()
            ->route('admin.peer.schools.index')
            ->with('status', 'School added to the Peer Learning directory.');
    }

    public function edit(School $school): View
    {
        return view('admin.peer.schools.edit', [
            'school' => $school->load('region'),
            'regions' => Region::query()->active()->ordered()->get(),
        ]);
    }

    public function update(
        UpdateSchoolRequest $request,
        School $school,
        AuditService $audit
    ): RedirectResponse {
        $before = $school->only([
            'name', 'region_id', 'district', 'ownership', 'gender', 'is_active', 'is_verified',
        ]);

        $school->update($request->validated());

        $audit->log('school.updated', $school, 'Updated school '.$school->name, $before, $school->fresh()->only([
            'name', 'region_id', 'district', 'ownership', 'gender', 'is_active', 'is_verified',
        ]));

        return redirect()
            ->route('admin.peer.schools.index')
            ->with('status', 'School updated.');
    }

    public function verify(School $school, AuditService $audit): RedirectResponse
    {
        $before = $school->only(['is_verified']);
        $school->update(['is_verified' => ! $school->is_verified]);

        $audit->log(
            'school.verification_changed',
            $school,
            ($school->is_verified ? 'Verified' : 'Unverified').' school directory entry '.$school->name,
            $before,
            $school->only(['is_verified'])
        );

        return back()->with('status', $school->is_verified
            ? 'School marked as verified in the directory.'
            : 'School verification removed.');
    }
}
