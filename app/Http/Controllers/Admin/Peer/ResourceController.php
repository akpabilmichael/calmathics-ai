<?php

namespace App\Http\Controllers\Admin\Peer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Peer\StoreResourceRequest;
use App\Http\Requests\Admin\Peer\UpdateResourceRequest;
use App\Models\CurriculumSubject;
use App\Models\Peer\Resource;
use App\Services\Peer\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ResourceController extends Controller
{
    public function index(Request $request): View
    {
        $query = Resource::query()->with(['subject', 'creator'])->latest();

        if ($request->filled('subject_id')) {
            $query->where('curriculum_subject_id', $request->integer('subject_id'));
        }

        if ($request->filled('status')) {
            if ($request->string('status')->toString() === 'approved') {
                $query->where('is_approved', true);
            } elseif ($request->string('status')->toString() === 'pending') {
                $query->where('is_approved', false);
            }
        }

        return view('admin.peer.resources.index', [
            'resources' => $query->paginate(20)->withQueryString(),
            'subjects' => CurriculumSubject::query()->active()->ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.peer.resources.create', [
            'subjects' => CurriculumSubject::query()->active()->ordered()->get(),
        ]);
    }

    public function store(StoreResourceRequest $request, AuditService $audit): RedirectResponse
    {
        $resource = Resource::create(array_merge($request->validated(), [
            'created_by' => $request->user()->id,
        ]));

        $audit->log('resource.created', $resource, 'Created learning resource '.$resource->title);

        return redirect()
            ->route('admin.peer.resources.index')
            ->with('status', 'Learning resource created.');
    }

    public function edit(Resource $resource): View
    {
        return view('admin.peer.resources.edit', [
            'resource' => $resource->load(['subject', 'creator']),
            'subjects' => CurriculumSubject::query()->active()->ordered()->get(),
        ]);
    }

    public function update(
        UpdateResourceRequest $request,
        Resource $resource,
        AuditService $audit
    ): RedirectResponse {
        $before = $resource->only(['title', 'type', 'url', 'is_approved', 'is_active']);
        $resource->update($request->validated());

        $audit->log(
            'resource.updated',
            $resource,
            'Updated learning resource '.$resource->title,
            $before,
            $resource->fresh()->only(['title', 'type', 'url', 'is_approved', 'is_active'])
        );

        return redirect()
            ->route('admin.peer.resources.index')
            ->with('status', 'Learning resource updated.');
    }

    public function toggle(Request $request, Resource $resource, AuditService $audit): RedirectResponse
    {
        $data = $request->validate([
            'field' => ['required', Rule::in(['approved', 'active'])],
        ]);

        $field = $data['field'] === 'approved' ? 'is_approved' : 'is_active';
        $resource->update([$field => ! $resource->{$field}]);

        $audit->log(
            'resource.toggled',
            $resource,
            'Toggled '.$field.' for resource '.$resource->title,
            [],
            [$field => $resource->fresh()->{$field}]
        );

        return back()->with('status', 'Resource updated.');
    }
}
