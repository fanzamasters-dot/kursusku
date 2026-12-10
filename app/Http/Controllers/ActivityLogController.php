<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $actions = ['CREATE', 'UPDATE', 'DELETE'];
        $modules = ['Course', 'Participant', 'Enrollment'];

        $action = in_array($request->query('action'), $actions, true) ? $request->query('action') : null;
        $module = in_array($request->query('module'), $modules, true) ? $request->query('module') : null;
        $userFilter = $request->query('user');
        $date = $request->query('date');

        $logs = ActivityLog::query()
            ->when($action, fn ($q) => $q->where('action', $action))
            ->when($module, fn ($q) => $q->where('module', $module))
            ->when($userFilter, function ($q) use ($userFilter) {
                return $userFilter === 'visitor'
                    ? $q->whereNull('user_id')
                    : $q->where('user_id', (int) $userFilter);
            })
            ->when($date, fn ($q) => $q->whereDate('created_at', $date))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $staff = User::whereIn('role', ['admin', 'operator'])->orderBy('name')->get();

        return view('activity-logs.index', compact(
            'logs', 'actions', 'modules', 'staff', 'action', 'module', 'userFilter', 'date'
        ));
    }
}
