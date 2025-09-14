<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Exception;

class FileController extends Controller
{
    /**
     * Display a listing of the files with pagination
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

            $query = File::query();

            if ($request->filled('school_id')) {
                $query->where('school_id', $request->school_id);
            }

            $files = $query->paginate($pageSize, ['*'], 'page', $pageIndex);

            return response()->json($files);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Store a newly created file
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'modal_type'     => 'required|string|max:255',
                'modal_id'       => 'required|integer',
                'file_name'      => 'nullable|string|max:1024',
                'file_thumbnail' => 'nullable|string|max:1024',
                'type'           => 'required|string',
                'file_url'       => 'required|string|max:1024',
                'school_id'      => 'required|integer|exists:schools,id',
            ]);

            $file = File::create($validated);

            return response()->json($file, 201);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Show a specific file
     */
    public function show($id)
    {
        try {
            $file = File::findOrFail($id);
            return response()->json($file);
        } catch (Exception $e) {
            return response()->json(['error' => 'File not found'], 404);
        }
    }

    /**
     * Update a file
     */
    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'modal_type'     => 'sometimes|required|string|max:255',
                'modal_id'       => 'sometimes|required|integer',
                'file_name'      => 'nullable|string|max:1024',
                'file_thumbnail' => 'nullable|string|max:1024',
                'type'           => 'sometimes|required|string',
                'file_url'       => 'sometimes|required|string|max:1024',
                'school_id'      => 'sometimes|required|integer|exists:schools,id',
            ]);

            $file = File::findOrFail($id);
            $file->update($validated);

            return response()->json($file);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => 'File not found or update failed'], 500);
        }
    }

    /**
     * Soft delete a file
     */
    public function destroy($id)
    {
        try {
            $file = File::findOrFail($id);
            $file->delete();

            return response()->json(['message' => 'File deleted successfully']);
        } catch (Exception $e) {
            return response()->json(['error' => 'File not found'], 404);
        }
    }
}
