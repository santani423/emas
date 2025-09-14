<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Guidance;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Exception;

class GuidanceController extends Controller
{
    /**
     * List all guidances with pagination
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

            $guidances = Guidance::paginate($pageSize, ['*'], 'page', $pageIndex);

            return response()->json($guidances);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Store a new guidance
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'nullable|string|max:100',
                'link' => 'nullable|string',
            ]);

            $guidance = Guidance::create($validated);

            return response()->json($guidance, 201);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Show a guidance by ID
     */
    public function show($id)
    {
        try {
            $guidance = Guidance::findOrFail($id);
            return response()->json($guidance);
        } catch (Exception $e) {
            return response()->json(['error' => 'Guidance not found'], 404);
        }
    }

    /**
     * Update a guidance
     */
    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'name' => 'nullable|string|max:100',
                'link' => 'nullable|string',
            ]);

            $guidance = Guidance::findOrFail($id);
            $guidance->update($validated);

            return response()->json($guidance);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => 'Guidance not found or update failed'], 500);
        }
    }

    /**
     * Delete a guidance
     */
    public function destroy($id)
    {
        try {
            $guidance = Guidance::findOrFail($id);
            $guidance->delete();

            return response()->json(['message' => 'Guidance deleted successfully']);
        } catch (Exception $e) {
            return response()->json(['error' => 'Guidance not found'], 404);
        }
    }
}
