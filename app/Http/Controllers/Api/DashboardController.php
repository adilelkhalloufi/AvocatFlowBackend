<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LegalCase;
use App\Models\Client;
use App\Models\CaseAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Get basic statistics
        $totalCases = LegalCase::count();
        $activeCases = LegalCase::active()->count();
        $completedCases = LegalCase::whereHas('caseStatus', function ($q) {
            $q->where('enum_value', 'termine');
        })->count();
        $urgentCases = LegalCase::urgent()->count();
        $totalClients = Client::count();
        
        // Cases this month
        $newCasesThisMonth = LegalCase::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // Cases by status
        $casesByStatus = LegalCase::select('case_status_id', DB::raw('count(*) as count'))
            ->with('caseStatus')
            ->groupBy('case_status_id')
            ->get()
            ->map(function ($item) {
                return [
                    'status' => $item->caseStatus->name,
                    'status_ar' => $item->caseStatus->name_ar,
                    'count' => $item->count,
                    'color' => $item->caseStatus->color,
                ];
            });

        // Cases by type
        $casesByType = LegalCase::select('case_type_id', DB::raw('count(*) as count'))
            ->with('caseType')
            ->groupBy('case_type_id')
            ->get()
            ->map(function ($item) {
                return [
                    'type' => $item->caseType->name,
                    'type_ar' => $item->caseType->name_ar,
                    'count' => $item->count,
                ];
            });

        // Upcoming deadlines (next 7 days)
        $upcomingDeadlines = LegalCase::with(['client', 'caseType', 'caseStatus'])
            ->whereNotNull('deadline_date')
            ->where('deadline_date', '>=', now())
            ->where('deadline_date', '<=', now()->addDays(7))
            ->orderBy('deadline_date', 'asc')
            ->limit(5)
            ->get();

        // Recent cases (last 5)
        $recentCases = LegalCase::with(['client', 'caseType', 'caseStatus'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'totalCases' => $totalCases,
                'activeCases' => $activeCases,
                'completedCases' => $completedCases,
                'urgentCases' => $urgentCases,
                'totalClients' => $totalClients,
                'newCasesThisMonth' => $newCasesThisMonth,
                'casesByStatus' => $casesByStatus,
                'casesByType' => $casesByType,
                'upcomingDeadlines' => $upcomingDeadlines,
                'recentCases' => $recentCases,
            ],
        ]);
    }

    public function casesByStatus()
    {
        $casesByStatus = LegalCase::select('case_status_id', DB::raw('count(*) as count'))
            ->with('caseStatus')
            ->groupBy('case_status_id')
            ->get()
            ->map(function ($item) {
                return [
                    'status' => $item->caseStatus->name,
                    'status_ar' => $item->caseStatus->name_ar,
                    'count' => $item->count,
                    'color' => $item->caseStatus->color,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $casesByStatus,
        ]);
    }

    public function casesByType()
    {
        $casesByType = LegalCase::select('case_type_id', DB::raw('count(*) as count'))
            ->with('caseType')
            ->groupBy('case_type_id')
            ->get()
            ->map(function ($item) {
                return [
                    'type' => $item->caseType->name,
                    'type_ar' => $item->caseType->name_ar,
                    'count' => $item->count,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $casesByType,
        ]);
    }

    public function monthlyStatistics()
    {
        $monthlyStats = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $count = LegalCase::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();
                
            $monthlyStats[] = [
                'month' => $date->format('M Y'),
                'count' => $count,
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $monthlyStats,
        ]);
    }
}
