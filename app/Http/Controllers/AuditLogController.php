<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $logs = ActivityLog::with('user')
            ->when($request->module, fn ($q, $m) => $q->where('module', $m))
            ->when($request->action, fn ($q, $a) => $q->where('action', $a))
            ->when($request->user_id, fn ($q, $u) => $q->where('user_id', $u))
            ->latest('created_at')
            ->paginate(25)
            ->withQueryString();

        $modules = ActivityLog::select('module')->distinct()->pluck('module');

        return view('audit-logs.index', compact('logs', 'modules'));
    }
}
