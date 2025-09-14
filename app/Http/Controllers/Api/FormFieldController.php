<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FormField;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Exception;

class FormFieldController extends Controller
{
    /**
     * Get list of form fields with pagination
     */
    public function index(Request $request)
    {
        try {
            $request->validate([
                'pageIndex' => 'nullable|integer|min:1',
                'pageSize'  => 'nullable|integer|min:1|max:100',
                'school_id' => 'nullable|integer|exists:schools,id',
            ]);

            $pageIndex = $request->get('pageIndex', 1);
            $pageSize  = $request->get('pageSize', 10);

            $query = FormField::query();

            if ($request->filled('school_id')) {
                $query->where('school_id', $request->school_id);
            }

            $formFields = $query->orderBy('rank')
                ->paginate($pageSize, ['*'], 'page', $pageIndex);

            return response()->json($formFields);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Store a new form field
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name'           => 'required|string|max:128',
                'type'           => 'required|string|max:128',
                'is_required'    => 'required|boolean',
                'default_values' => 'nullable|string',
                'school_id'      => 'required|integer|exists:schools,id',
                'rank'           => 'required|integer|min:0',
            ]);

            $formField = FormField::create($validated);

            return response()->json($formField, 201);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Show a form field by ID
     */
    public function show($id)
    {
        try {
            $formField = FormField::findOrFail($id);
            return response()->json($formField);
        } catch (Exception $e) {
            return response()->json(['error' => 'Form field not found'], 404);
        }
    }

    /**
     * Update a form field
     */
    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'name'           => 'sometimes|required|string|max:128',
                'type'           => 'sometimes|required|string|max:128',
                'is_required'    => 'sometimes|required|boolean',
                'default_values' => 'nullable|string',
                'school_id'      => 'sometimes|required|integer|exists:schools,id',
                'rank'           => 'sometimes|required|integer|min:0',
            ]);

            $formField = FormField::findOrFail($id);
            $formField->update($validated);

            return response()->json($formField);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => 'Form field not found or update failed'], 500);
        }
    }

    /**
     * Delete a form field (soft delete)
     */
    public function destroy($id)
    {
        try {
            $formField = FormField::findOrFail($id);
            $formField->delete();

            return response()->json(['message' => 'Form field deleted successfully']);
        } catch (Exception $e) {
            return response()->json(['error' => 'Form field not found'], 404);
        }
    }
}
