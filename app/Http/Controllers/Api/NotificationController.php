<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CaseAlert;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $query = CaseAlert::with(['legalCase.client']);

        // Filter unread notifications
        if ($request->has('unread') && $request->unread === 'true') {
            $query->unread();
        }

        // Filter by type
        if ($request->has('type') && !empty($request->type)) {
            $query->where('type', $request->type);
        }

        $perPage = $request->get('per_page', 15);
        $notifications = $query->orderBy('created_at', 'desc')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $notifications,
        ]);
    }

    public function markAsRead(CaseAlert $alert)
    {
        $alert->update(['is_read' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Notification marked as read',
        ]);
    }

    public function markAllAsRead()
    {
        CaseAlert::where('is_read', false)->update(['is_read' => true]);

        return response()->json([
            'success' => true,
            'message' => 'All notifications marked as read',
        ]);
    }

    public function alerts(Request $request)
    {
        $alerts = CaseAlert::with(['legalCase.client'])
            ->where('alert_date', '>=', now())
            ->orderBy('alert_date', 'asc')
            ->limit(10)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $alerts,
        ]);
    }

    public function deadlines(Request $request)
    {
        $days = $request->get('days', 7);
        
        $cases = \App\Models\LegalCase::with(['client', 'caseType', 'caseStatus'])
            ->whereNotNull('deadline_date')
            ->where('deadline_date', '>=', now())
            ->where('deadline_date', '<=', now()->addDays($days))
            ->orderBy('deadline_date', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $cases,
        ]);
    }
}
