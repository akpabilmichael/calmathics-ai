<?php

namespace App\Http\Controllers\Admin\Peer;

use App\Http\Controllers\Controller;
use App\Models\Peer\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $query = AuditLog::query()->with('actor')->latest();

        if ($request->filled('action')) {
            $query->where('action', 'like', '%'.$request->string('action')->toString().'%');
        }

        if ($request->filled('actor')) {
            $query->whereHas('actor', fn ($query) => $query->where('name', 'like', '%'.$request->string('actor')->toString().'%'));
        }

        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date('date'));
        }

        return view('admin.peer.audit.index', [
            'logs' => $query->paginate(30)->withQueryString(),
        ]);
    }
}
