<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SchoolSetting;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Exception;

class SchoolSettingController extends Controller
{
    /**
     * List school settings with pagination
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

            $settings = SchoolSetting::orderBy('id')
                ->paginate($pageSize, ['*'], 'page', $pageIndex);

            return response()->json($settings);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Store a new school setting
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name'      => 'required|string|max:255',
                'data'      => 'required|string',
                'type'      => 'nullable|string|max:255',
                'school_id' => 'required|integer|exists:schools,id',
            ]);

            $setting = SchoolSetting::create($validated);

            return response()->json($setting, 201);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Show a school setting by ID
     */
    public function show($id)
    {
        try {
            $setting = SchoolSetting::findOrFail($id);
            return response()->json($setting);
        } catch (Exception $e) {
            return response()->json(['error' => 'Record not found'], 404);
        }
    }

    /**
     * Update a school setting
     */
    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'name'      => 'sometimes|required|string|max:255',
                'data'      => 'sometimes|required|string',
                'type'      => 'nullable|string|max:255',
                'school_id' => 'sometimes|required|integer|exists:schools,id',
            ]);

            $setting = SchoolSetting::findOrFail($id);
            $setting->update($validated);

            return response()->json($setting);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => 'Record not found or update failed'], 500);
        }
    }

    /**
     * Delete a school setting
     */
    public function destroy($id)
    {
        try {
            $setting = SchoolSetting::findOrFail($id);
            $setting->delete();

            return response()->json(['message' => 'Record deleted successfully']);
        } catch (Exception $e) {
            return response()->json(['error' => 'Record not found'], 404);
        }
    }
}
