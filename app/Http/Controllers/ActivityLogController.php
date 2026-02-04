<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    /**
     * Display a listing of the activity logs.
     */
    public function index(Request $request)
    {
        $logs = ActivityLog::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $actionTypes = ActivityLog::distinct('action')->pluck('action')->toArray();
        $modelTypes = ActivityLog::distinct('model_type')->pluck('model_type')->toArray();

        return view('activity-logs.index', compact('logs', 'actionTypes', 'modelTypes'));
    }

    /**
     * Filter activity logs.
     */
    public function filter(Request $request)
    {
        $query = ActivityLog::with('user');

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('model_type')) {
            $query->where('model_type', $request->model_type);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $logs = $query->orderBy('created_at', 'desc')->paginate(15);

        $actionTypes = ActivityLog::distinct('action')->pluck('action')->toArray();
        $modelTypes = ActivityLog::distinct('model_type')->pluck('model_type')->toArray();

        return view('activity-logs.index', compact('logs', 'actionTypes', 'modelTypes'));
    }

    /**
     * Show login activities.
     */
    public function loginActivities(Request $request)
    {
        $logs = ActivityLog::where('action', 'login')
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('activity-logs.login-activities', compact('logs'));
    }

    /**
     * Show the activity log details.
     */
    public function show(ActivityLog $log)
    {
        return view('activity-logs.show', compact('log'));
    }
}
