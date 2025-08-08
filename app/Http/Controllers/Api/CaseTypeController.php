<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CaseType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CaseTypeController extends Controller
{
    public function index()
    {
        $caseTypes = CaseType::orderBy('name', 'asc')->get();

        return response()->json([
            'success' => true,
            'data' => $caseTypes,
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'name_ar' => 'required|string|max:255',
            'description' => 'nullable|string',
            'enum_value' => 'required|string|unique:case_types,enum_value',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $caseType = CaseType::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Case type created successfully',
            'data' => $caseType,
        ], 201);
    }

    public function show(CaseType $caseType)
    {
        return response()->json([
            'success' => true,
            'data' => $caseType,
        ]);
    }

    public function update(Request $request, CaseType $caseType)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'name_ar' => 'required|string|max:255',
            'description' => 'nullable|string',
            'enum_value' => 'required|string|unique:case_types,enum_value,' . $caseType->id,
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $caseType->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Case type updated successfully',
            'data' => $caseType,
        ]);
    }

    public function destroy(CaseType $caseType)
    {
        // Check if case type is being used
        if ($caseType->cases()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete case type with associated cases',
            ], 409);
        }

        $caseType->delete();

        return response()->json([
            'success' => true,
            'message' => 'Case type deleted successfully',
        ]);
    }
}
