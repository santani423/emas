<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Exception;

class MediaController extends Controller
{
    /**
     * List medias with pagination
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

            $medias = Media::orderBy('id')
                ->paginate($pageSize, ['*'], 'page', $pageIndex);

            return response()->json($medias);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Store a new media
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name'      => 'required|string|max:512',
                'school_id' => 'required|integer|exists:schools,id',
            ]);

            $media = Media::create($validated);

            return response()->json($media, 201);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Show a media by ID
     */
    public function show($id)
    {
        try {
            $media = Media::findOrFail($id);
            return response()->json($media);
        } catch (Exception $e) {
            return response()->json(['error' => 'Media not found'], 404);
        }
    }

    /**
     * Update a media
     */
    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'name'      => 'sometimes|required|string|max:512',
                'school_id' => 'sometimes|required|integer|exists:schools,id',
            ]);

            $media = Media::findOrFail($id);
            $media->update($validated);

            return response()->json($media);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => 'Media not found or update failed'], 500);
        }
    }

    /**
     * Delete a media
     */
    public function destroy($id)
    {
        try {
            $media = Media::findOrFail($id);
            $media->delete();

            return response()->json(['message' => 'Media deleted successfully']);
        } catch (Exception $e) {
            return response()->json(['error' => 'Media not found'], 404);
        }
    }
}
