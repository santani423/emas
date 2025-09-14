<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Exception;

class FaqController extends Controller
{
    /**
     * Display a listing of FAQs with pagination.
     */
    public function index(Request $request)
    {
        try {
            $validated = $request->validate([
                'pageIndex' => 'nullable|integer|min:1',
                'pageSize'  => 'nullable|integer|min:1|max:100',
                'school_id' => 'nullable|integer|exists:schools,id',
            ]);

            $pageIndex = $validated['pageIndex'] ?? 1;
            $pageSize  = $validated['pageSize'] ?? 10;

            $query = Faq::query();

            if (isset($validated['school_id'])) {
                $query->where('school_id', $validated['school_id']);
            }

            $total = $query->count();
            $faqs = $query->skip(($pageIndex - 1) * $pageSize)
                          ->take($pageSize)
                          ->get();

            return response()->json([
                'success'    => true,
                'message'    => 'FAQ list retrieved successfully',
                'data'       => $faqs,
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
                'message' => 'Failed to fetch FAQ list: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Store a newly created FAQ.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'title'       => 'required|string|max:255',
                'description' => 'required|string',
                'school_id'   => 'nullable|integer|exists:schools,id',
            ]);

            $faq = Faq::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'FAQ created successfully',
                'data'    => $faq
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
                'message' => 'Failed to create FAQ: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified FAQ.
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

            $faq = Faq::find($id);

            if (!$faq) {
                return response()->json([
                    'success' => false,
                    'message' => 'FAQ not found',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'FAQ retrieved successfully',
                'data'    => $faq
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch FAQ: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update the specified FAQ.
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

            $faq = Faq::find($id);

            if (!$faq) {
                return response()->json([
                    'success' => false,
                    'message' => 'FAQ not found',
                ], 404);
            }

            $validated = $request->validate([
                'title'       => 'required|string|max:255',
                'description' => 'required|string',
                'school_id'   => 'nullable|integer|exists:schools,id',
            ]);

            $faq->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'FAQ updated successfully',
                'data'    => $faq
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
                'message' => 'Failed to update FAQ: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove the specified FAQ.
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

            $faq = Faq::find($id);

            if (!$faq) {
                return response()->json([
                    'success' => false,
                    'message' => 'FAQ not found',
                ], 404);
            }

            $faq->delete();

            return response()->json([
                'success' => true,
                'message' => 'FAQ deleted successfully',
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete FAQ: ' . $e->getMessage(),
            ], 500);
        }
    }
}
