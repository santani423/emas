<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Exception;

class SystemSettingController extends Controller
{
    /**
     * List system settings with pagination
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

            $data = SystemSetting::orderBy('id')
                ->paginate($pageSize, ['*'], 'page', $pageIndex);

            return response()->json($data);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Store a new system setting
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:system_settings,name',
                'data' => 'required|string',
                'type' => 'nullable|string|max:255',
            ]);

            $setting = SystemSetting::create($validated);

            return response()->json($setting, 201);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Show system setting by ID
     */
    public function show($id)
    {
        try {
            $setting = SystemSetting::findOrFail($id);
            return response()->json($setting);
        } catch (Exception $e) {
            return response()->json(['error' => 'System setting not found'], 404);
        }
    }

    /**
     * Update a system setting
     */
    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'name' => 'sometimes|required|string|max:255|unique:system_settings,name,' . $id,
                'data' => 'sometimes|required|string',
                'type' => 'sometimes|nullable|string|max:255',
            ]);

            $setting = SystemSetting::findOrFail($id);
            $setting->update($validated);

            return response()->json($setting);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => 'System setting not found or update failed'], 500);
        }
    }

    /**
     * Delete a system setting
     */
    public function destroy($id)
    {
        try {
            $setting = SystemSetting::findOrFail($id);
            $setting->delete();

            return response()->json(['message' => 'System setting deleted successfully']);
        } catch (Exception $e) {
            return response()->json(['error' => 'System setting not found'], 404);
        }
    }
}
