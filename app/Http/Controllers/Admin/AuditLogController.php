<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $logs = AuditLog::with('user:id,name,email,role')
            ->when($request->action, fn($q) => $q->where('action', $request->action))
            ->orderBy('created_at', 'desc')
            ->paginate(25);

        return view('admin.audit-logs.index', compact('logs'));
    }
}
