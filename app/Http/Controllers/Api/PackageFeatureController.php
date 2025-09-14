<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PackageFeature;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Exception;

class PackageFeatureController extends Controller
{
    /**
     * List package_features with pagination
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

            $packageFeatures = PackageFeature::orderBy('id')
                ->paginate($pageSize, ['*'], 'page', $pageIndex);

            return response()->json($packageFeatures);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Store a new package_feature
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'package_id' => 'required|integer|exists:packages,id',
                'feature_id' => 'required|integer|exists:features,id',
            ]);

            $packageFeature = PackageFeature::create($validated);

            return response()->json($packageFeature, 201);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Show a package_feature by ID
     */
    public function show($id)
    {
        try {
            $packageFeature = PackageFeature::findOrFail($id);
            return response()->json($packageFeature);
        } catch (Exception $e) {
            return response()->json(['error' => 'Record not found'], 404);
        }
    }

    /**
     * Update a package_feature
     */
    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'package_id' => 'sometimes|required|integer|exists:packages,id',
                'feature_id' => 'sometimes|required|integer|exists:features,id',
            ]);

            $packageFeature = PackageFeature::findOrFail($id);
            $packageFeature->update($validated);

            return response()->json($packageFeature);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => 'Record not found or update failed'], 500);
        }
    }

    /**
     * Delete a package_feature
     */
    public function destroy($id)
    {
        try {
            $packageFeature = PackageFeature::findOrFail($id);
            $packageFeature->delete();

            return response()->json(['message' => 'Record deleted successfully']);
        } catch (Exception $e) {
            return response()->json(['error' => 'Record not found'], 404);
        }
    }
}
