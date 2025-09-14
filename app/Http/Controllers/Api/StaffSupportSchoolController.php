<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\StaffSupportSchool;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Exception;

class StaffSupportSchoolController extends Controller
{
    /**
     * List staff support schools with pagination
     */
    public function index(Request $request)
    {
        try {
            $request->validate([
                'pageIndex' => 'nullable|integer|min:1',
                'pageSize'  => 'nullable|integer|min:1|max:100',
            ]);

            $pageIndex = $request->get('pageIndex', 1);
            $pageSize  = $request->get('pageSize', 10);

            $data = StaffSupportSchool::orderBy('id')
                ->paginate($pageSize, ['*'], 'page', $pageIndex);

            return response()->json($data);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Store a new staff support school
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'user_id'   => 'required|integer|exists:users,id',
                'school_id' => 'required|integer|exists:schools,id',
            ]);

            $record = StaffSupportSchool::create($validated);

            return response()->json($record, 201);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Show a staff support school by ID
     */
    public function show($id)
    {
        try {
            $record = StaffSupportSchool::findOrFail($id);
            return response()->json($record);
        } catch (Exception $e) {
            return response()->json(['error' => 'Record not found'], 404);
        }
    }

    /**
     * Update a staff support school
     */
    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'user_id'   => 'sometimes|required|integer|exists:users,id',
                'school_id' => 'sometimes|required|integer|exists:schools,id',
            ]);

            $record = StaffSupportSchool::findOrFail($id);
            $record->update($validated);

            return response()->json($record);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => 'Record not found or update failed'], 500);
        }
    }

    /**
     * Delete a staff support school
     */
    public function destroy($id)
    {
        try {
            $record = StaffSupportSchool::findOrFail($id);
            $record->delete();

            return response()->json(['message' => 'Record deleted successfully']);
        } catch (Exception $e) {
            return response()->json(['error' => 'Record not found'], 404);
        }
    }
}
