<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Feature;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Exception;

class FeatureController extends Controller
{
    /**
     * Get all features with pagination
     */
    public function index(Request $request)
    {
        try {
            $validated = $request->validate([
                'pageIndex' => 'nullable|integer|min:1',
                'pageSize'  => 'nullable|integer|min:1|max:100',
            ]);

            $pageIndex = $validated['pageIndex'] ?? 1;
            $pageSize  = $validated['pageSize'] ?? 10;

            $query = Feature::query();

            $total = $query->count();
            $data  = $query->orderBy('id', 'desc')
                           ->skip(($pageIndex - 1) * $pageSize)
                           ->take($pageSize)
                           ->get();

            return response()->json([
                'success'    => true,
                'message'    => 'Features retrieved successfully',
                'data'       => $data,
                'pagination' => [
                    'pageIndex' => $pageIndex,
                    'pageSize'  => $pageSize,
                    'total'     => $total,
                    'totalPage' => ceil($total / $pageSize),
                ]
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors'  => $e->errors(),
            ], 422);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Store a new feature
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name'         => 'required|string|max:255',
                'is_default'   => 'required|boolean',
                'status'       => 'required|integer|in:0,1',
                'required_vps' => 'required|integer|min:0',
            ]);

            $feature = Feature::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Feature created successfully',
                'data'    => $feature
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors'  => $e->errors(),
            ], 422);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Show a feature by ID
     */
    public function show($id)
    {
        try {
            if (!is_numeric($id)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid ID format',
                ], 422);
            }

            $feature = Feature::find($id);
            if (!$feature) {
                return response()->json([
                    'success' => false,
                    'message' => 'Feature not found',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Feature retrieved successfully',
                'data'    => $feature
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update a feature
     */
    public function update(Request $request, $id)
    {
        try {
            if (!is_numeric($id)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid ID format',
                ], 422);
            }

            $feature = Feature::find($id);
            if (!$feature) {
                return response()->json([
                    'success' => false,
                    'message' => 'Feature not found',
                ], 404);
            }

            $validated = $request->validate([
                'name'         => 'required|string|max:255',
                'is_default'   => 'required|boolean',
                'status'       => 'required|integer|in:0,1',
                'required_vps' => 'required|integer|min:0',
            ]);

            $feature->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Feature updated successfully',
                'data'    => $feature
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors'  => $e->errors(),
            ], 422);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete a feature
     */
    public function destroy($id)
    {
        try {
            if (!is_numeric($id)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid ID format',
                ], 422);
            }

            $feature = Feature::find($id);
            if (!$feature) {
                return response()->json([
                    'success' => false,
                    'message' => 'Feature not found',
                ], 404);
            }

            $feature->delete();

            return response()->json([
                'success' => true,
                'message' => 'Feature deleted successfully',
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete: ' . $e->getMessage(),
            ], 500);
        }
    }
}
