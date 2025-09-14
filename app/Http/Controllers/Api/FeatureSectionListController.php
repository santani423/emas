<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FeatureSectionList;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Exception;

class FeatureSectionListController extends Controller
{
    /**
     * Get list with pagination.
     */
    public function index(Request $request)
    {
        try {
            $validated = $request->validate([
                'pageIndex'          => 'nullable|integer|min:1',
                'pageSize'           => 'nullable|integer|min:1|max:100',
                'feature_section_id' => 'nullable|integer|exists:feature_sections,id',
            ]);

            $pageIndex = $validated['pageIndex'] ?? 1;
            $pageSize  = $validated['pageSize'] ?? 10;

            $query = FeatureSectionList::query();

            if (isset($validated['feature_section_id'])) {
                $query->where('feature_section_id', $validated['feature_section_id']);
            }

            $total = $query->count();
            $lists = $query->skip(($pageIndex - 1) * $pageSize)
                           ->take($pageSize)
                           ->get();

            return response()->json([
                'success'    => true,
                'message'    => 'Feature section list retrieved successfully',
                'data'       => $lists,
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
                'message' => 'Failed to fetch list: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Store new record.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'feature_section_id' => 'required|integer|exists:feature_sections,id',
                'feature'            => 'nullable|string|max:255',
                'description'        => 'nullable|string',
                'image'              => 'nullable|string|max:255',
            ]);

            $item = FeatureSectionList::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Feature section list created successfully',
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
     * Show specific record.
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

            $item = FeatureSectionList::find($id);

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
                'message' => 'Failed to fetch data: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update record.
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

            $item = FeatureSectionList::find($id);

            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data not found',
                ], 404);
            }

            $validated = $request->validate([
                'feature_section_id' => 'required|integer|exists:feature_sections,id',
                'feature'            => 'nullable|string|max:255',
                'description'        => 'nullable|string',
                'image'              => 'nullable|string|max:255',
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
     * Delete record.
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

            $item = FeatureSectionList::find($id);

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
