<?php

namespace App\Http\Controllers\Peer;

use App\Http\Controllers\Controller;
use App\Models\CurriculumSubject;
use App\Models\Peer\Resource;
use Illuminate\View\View;

class ResourceController extends Controller
{
    public function index(): View
    {
        return view('peer.resources.index', [
            'subjects' => CurriculumSubject::query()->active()->ordered()->get(),
            'resources' => Resource::query()->visible()->with('subject')->orderBy('title')->get(),
        ]);
    }
}
