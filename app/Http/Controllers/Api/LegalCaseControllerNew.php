<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LegalCase;
use App\Models\Client;
use App\Models\CaseType;
use App\Models\CaseStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class LegalCaseController extends Controller
{
    public function index(Request $request)
    {
        $query = LegalCase::with([
            'client',
            'caseType',
            'caseStatus',
            'currentPhase',
            'user'
        ]);

        // Filter by status
        if ($request->has('status') && !empty($request->status)) {
            $query->whereHas('caseStatus', function ($q) use ($request) {
                $q->where('enum_value', $request->status);
            });
        }

        // Filter by case type
        if ($request->has('case_type') && !empty($request->case_type)) {
            $query->where('case_type_id', $request->case_type);
        }

        // Filter by client
        if ($request->has('client_id') && !empty($request->client_id)) {
            $query->where('client_id', $request->client_id);
        }

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('case_number', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('client', function ($clientQuery) use ($search) {
                        $clientQuery->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter urgent cases (deadline within next 7 days)
        if ($request->has('urgent') && $request->urgent === 'true') {
            $query->urgent();
        }

        // Filter active cases
        if ($request->has('active') && $request->active === 'true') {
            $query->active();
        }

        $perPage = $request->get('per_page', 15);
        $cases = $query->orderBy('created_at', 'desc')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $cases,
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'client_id' => 'required|exists:clients,id',
            'case_type_id' => 'required|exists:case_types,id',
            'deadline_date' => 'nullable|date',
            'court' => 'nullable|string|max:255',
            'opposing_party' => 'nullable|string|max:255',
            'is_client_defendant' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Get default "nouveau" status
        $defaultStatus = CaseStatus::where('enum_value', 'nouveau')->first();
        if (!$defaultStatus) {
            return response()->json([
                'success' => false,
                'message' => 'Default case status not found. Please run seeders.',
            ], 500);
        }

        $data = $request->all();
        $data['case_status_id'] = $defaultStatus->id;
        $data['user_id'] = Auth::id();

        $case = LegalCase::create($data);
        $case->load(['client', 'caseType', 'caseStatus', 'user']);

        return response()->json([
            'success' => true,
            'message' => 'Case created successfully',
            'data' => $case,
        ], 201);
    }

    public function show(LegalCase $legalCase)
    {
        $legalCase->load([
            'client',
            'caseType',
            'caseStatus',
            'currentPhase',
            'user',
            'documents',
            'notes.user',
            'alerts',
            'phases.casePhase'
        ]);

        return response()->json([
            'success' => true,
            'data' => $legalCase,
        ]);
    }

    public function update(Request $request, LegalCase $legalCase)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'client_id' => 'required|exists:clients,id',
            'case_type_id' => 'required|exists:case_types,id',
            'case_status_id' => 'required|exists:case_statuses,id',
            'deadline_date' => 'nullable|date',
            'court' => 'nullable|string|max:255',
            'opposing_party' => 'nullable|string|max:255',
            'is_client_defendant' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $legalCase->update($request->all());
        $legalCase->load(['client', 'caseType', 'caseStatus', 'user']);

        return response()->json([
            'success' => true,
            'message' => 'Case updated successfully',
            'data' => $legalCase,
        ]);
    }

    public function destroy(LegalCase $legalCase)
    {
        $legalCase->delete();

        return response()->json([
            'success' => true,
            'message' => 'Case deleted successfully',
        ]);
    }

    public function documents(LegalCase $legalCase)
    {
        $documents = $legalCase->documents()->orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $documents,
        ]);
    }

    public function notes(LegalCase $legalCase)
    {
        $notes = $legalCase->notes()
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $notes,
        ]);
    }

    public function addNote(Request $request, LegalCase $legalCase)
    {
        $validator = Validator::make($request->all(), [
            'content' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $note = $legalCase->notes()->create([
            'content' => $request->content,
            'user_id' => Auth::id(),
        ]);

        $note->load('user');

        return response()->json([
            'success' => true,
            'message' => 'Note added successfully',
            'data' => $note,
        ], 201);
    }
}
