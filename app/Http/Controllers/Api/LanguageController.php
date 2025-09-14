<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Language;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Exception;

class LanguageController extends Controller
{
    /**
     * List languages with pagination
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

            $languages = Language::orderBy('id')
                ->paginate($pageSize, ['*'], 'page', $pageIndex);

            return response()->json($languages);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Store a new language
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name'    => 'required|string|max:512',
                'code'    => 'required|string|max:64|unique:languages,code',
                'file'    => 'required|string|max:512',
                'status'  => 'required|boolean',
                'is_rtl'  => 'required|boolean',
            ]);

            $language = Language::create($validated);

            return response()->json($language, 201);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Show a language by ID
     */
    public function show($id)
    {
        try {
            $language = Language::findOrFail($id);
            return response()->json($language);
        } catch (Exception $e) {
            return response()->json(['error' => 'Language not found'], 404);
        }
    }

    /**
     * Update a language
     */
    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'name'    => 'sometimes|required|string|max:512',
                'code'    => 'sometimes|required|string|max:64|unique:languages,code,' . $id,
                'file'    => 'sometimes|required|string|max:512',
                'status'  => 'sometimes|required|boolean',
                'is_rtl'  => 'sometimes|required|boolean',
            ]);

            $language = Language::findOrFail($id);
            $language->update($validated);

            return response()->json($language);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => 'Language not found or update failed'], 500);
        }
    }

    /**
     * Delete a language
     */
    public function destroy($id)
    {
        try {
            $language = Language::findOrFail($id);
            $language->delete();

            return response()->json(['message' => 'Language deleted successfully']);
        } catch (Exception $e) {
            return response()->json(['error' => 'Language not found'], 404);
        }
    }
}
