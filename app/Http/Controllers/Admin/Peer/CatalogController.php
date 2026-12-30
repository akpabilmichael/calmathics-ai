<?php

namespace App\Http\Controllers\Admin\Peer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Peer\StoreProgrammeRequest;
use App\Http\Requests\Admin\Peer\StoreSubjectRequest;
use App\Http\Requests\Admin\Peer\UpdateProgrammeRequest;
use App\Http\Requests\Admin\Peer\UpdateRegionRequest;
use App\Http\Requests\Admin\Peer\UpdateSubjectRequest;
use App\Models\AcademicProgramme;
use App\Models\CurriculumSubject;
use App\Models\Region;
use App\Services\Peer\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(): View
    {
        return view('admin.peer.catalog.index', [
            'subjects' => CurriculumSubject::query()->ordered()->get(),
            'programmes' => AcademicProgramme::query()->ordered()->get(),
            'regions' => Region::query()->ordered()->get(),
        ]);
    }

    public function storeSubject(StoreSubjectRequest $request, AuditService $audit): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $subject = CurriculumSubject::create($data);

        $audit->log('catalog.subject.created', $subject, 'Created subject '.$subject->name, [], $subject->only([
            'name', 'slug', 'is_active', 'sort_order',
        ]));

        return back()->with('status', 'Subject added.');
    }

    public function updateSubject(
        UpdateSubjectRequest $request,
        CurriculumSubject $subject,
        AuditService $audit
    ): RedirectResponse {
        $data = $request->validated();
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $before = $subject->only(['name', 'is_active', 'sort_order']);
        $subject->update($data);

        $audit->log('catalog.subject.updated', $subject, 'Updated subject '.$subject->name, $before, $subject->fresh()->only([
            'name', 'is_active', 'sort_order',
        ]));

        return back()->with('status', 'Subject updated.');
    }

    public function storeProgramme(StoreProgrammeRequest $request, AuditService $audit): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $programme = AcademicProgramme::create($data);

        $audit->log('catalog.programme.created', $programme, 'Created programme '.$programme->name, [], $programme->only([
            'name', 'slug', 'is_active', 'sort_order',
        ]));

        return back()->with('status', 'Academic programme added.');
    }

    public function updateProgramme(
        UpdateProgrammeRequest $request,
        AcademicProgramme $programme,
        AuditService $audit
    ): RedirectResponse {
        $data = $request->validated();
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $before = $programme->only(['name', 'is_active', 'sort_order']);
        $programme->update($data);

        $audit->log('catalog.programme.updated', $programme, 'Updated programme '.$programme->name, $before, $programme->fresh()->only([
            'name', 'is_active', 'sort_order',
        ]));

        return back()->with('status', 'Academic programme updated.');
    }

    public function updateRegion(
        UpdateRegionRequest $request,
        Region $region,
        AuditService $audit
    ): RedirectResponse {
        $data = $request->validated();
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $before = $region->only(['is_active', 'sort_order']);
        $region->update($data);

        $audit->log('catalog.region.updated', $region, 'Updated region '.$region->name, $before, $region->fresh()->only([
            'is_active', 'sort_order',
        ]));

        return back()->with('status', 'Region updated.');
    }
}
