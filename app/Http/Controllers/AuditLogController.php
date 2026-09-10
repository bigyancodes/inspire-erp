<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    /**
     * Display a searchable, filterable audit log ledger.
     */
    public function index(Request $request): View
    {
        $this->authorizeAccess();

        $query = AuditLog::with('user')->latest();

        // Search text
        if ($request->filled('q')) {
            $q = trim((string) $request->input('q'));
            $query->where(function ($sub) use ($q) {
                $sub->where('description', 'like', "%{$q}%")
                    ->orWhere('entity_name', 'like', "%{$q}%")
                    ->orWhere('user_name', 'like', "%{$q}%")
                    ->orWhere('ip_address', 'like', "%{$q}%")
                    ->orWhere('action', 'like', "%{$q}%");
            });
        }

        // Action filter
        if ($request->filled('action')) {
            $query->where('action', $request->input('action'));
        }

        // User filter
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->input('user_id'));
        }

        // Date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->input('date_from'));
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->input('date_to'));
        }

        $logs = $query->paginate(25)->withQueryString();

        // Metadata for filters
        $users = User::orderBy('name')->get();
        $actions = AuditLog::select('action')->distinct()->orderBy('action')->pluck('action');

        $stats = [
            'total_events' => AuditLog::count(),
            'events_today' => AuditLog::whereDate('created_at', today())->count(),
            'active_staff_audited' => AuditLog::distinct('user_id')->count('user_id'),
        ];

        return view('safety.audit-logs', compact('logs', 'users', 'actions', 'stats'));
    }

    /**
     * Ensure only Head and Superuser can access security audit logs.
     */
    protected function authorizeAccess(): void
    {
        if (! auth()->user()->hasRole([User::ROLE_HEAD, User::ROLE_SUPERUSER])) {
            abort(403, 'Unauthorized. Access to safety audit logs is restricted to Executive Management.');
        }
    }
}
