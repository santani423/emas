<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FeatureSection;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Exception;

class FeatureSectionController extends Controller
{
    /**
     * Get list with pagination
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

            $query = FeatureSection::query();

            $total = $query->count();
            $data  = $query->orderBy('rank', 'asc')
                           ->skip(($pageIndex - 1) * $pageSize)
                           ->take($pageSize)
                           ->get();

            return response()->json([
                'success'    => true,
                'message'    => 'Feature sections retrieved successfully',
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
     * Store new section
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'title'   => 'required|string|max:255',
                'heading' => 'nullable|string|max:255',
                'rank'    => 'required|integer|min:0',
            ]);

            $item = FeatureSection::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Feature section created successfully',
                'data'    => $item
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
     * Show section by ID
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

            $item = FeatureSection::find($id);

            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data not found',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Data retrieved successfully',
                'data'    => $item
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update section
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

            $item = FeatureSection::find($id);
            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data not found',
                ], 404);
            }

            $validated = $request->validate([
                'title'   => 'required|string|max:255',
                'heading' => 'nullable|string|max:255',
                'rank'    => 'required|integer|min:0',
            ]);

            $item->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Data updated successfully',
                'data'    => $item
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
     * Delete section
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

            $item = FeatureSection::find($id);
            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data not found',
                ], 404);
            }

            $item->delete();

            return response()->json([
                'success' => true,
                'message' => 'Data deleted successfully',
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete: ' . $e->getMessage(),
            ], 500);
        }
    }
}
