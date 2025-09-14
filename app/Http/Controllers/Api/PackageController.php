<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Exception;

class PackageController extends Controller
{
    /**
     * List packages with pagination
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

            $packages = Package::orderBy('id')
                ->paginate($pageSize, ['*'], 'page', $pageIndex);

            return response()->json($packages);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Store a new package
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name'            => 'required|string|max:255',
                'description'     => 'nullable|string|max:255',
                'tagline'         => 'nullable|string|max:255',
                'student_charge'  => 'required|numeric|min:0',
                'staff_charge'    => 'required|numeric|min:0',
                'days'            => 'required|integer|min:1',
                'type'            => 'required|integer',
                'no_of_students'  => 'required|integer|min:0',
                'no_of_staffs'    => 'required|integer|min:0',
                'charges'         => 'required|numeric|min:0',
                'status'          => 'required|integer',
                'is_trial'        => 'required|integer',
                'highlight'       => 'required|integer',
                'rank'            => 'required|integer|min:0',
            ]);

            $package = Package::create($validated);

            return response()->json($package, 201);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Show a package by ID
     */
    public function show($id)
    {
        try {
            $package = Package::findOrFail($id);
            return response()->json($package);
        } catch (Exception $e) {
            return response()->json(['error' => 'Package not found'], 404);
        }
    }

    /**
     * Update a package
     */
    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'name'            => 'sometimes|required|string|max:255',
                'description'     => 'nullable|string|max:255',
                'tagline'         => 'nullable|string|max:255',
                'student_charge'  => 'sometimes|required|numeric|min:0',
                'staff_charge'    => 'sometimes|required|numeric|min:0',
                'days'            => 'sometimes|required|integer|min:1',
                'type'            => 'sometimes|required|integer',
                'no_of_students'  => 'sometimes|required|integer|min:0',
                'no_of_staffs'    => 'sometimes|required|integer|min:0',
                'charges'         => 'sometimes|required|numeric|min:0',
                'status'          => 'sometimes|required|integer',
                'is_trial'        => 'sometimes|required|integer',
                'highlight'       => 'sometimes|required|integer',
                'rank'            => 'sometimes|required|integer|min:0',
            ]);

            $package = Package::findOrFail($id);
            $package->update($validated);

            return response()->json($package);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => 'Package not found or update failed'], 500);
        }
    }

    /**
     * Delete a package
     */
    public function destroy($id)
    {
        try {
            $package = Package::findOrFail($id);
            $package->delete();

            return response()->json(['message' => 'Package deleted successfully']);
        } catch (Exception $e) {
            return response()->json(['error' => 'Package not found'], 404);
        }
    }
}
