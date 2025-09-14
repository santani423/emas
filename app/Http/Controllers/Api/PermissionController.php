<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Exception;

class PermissionController extends Controller
{
    /**
     * List permissions with pagination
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

            $permissions = Permission::orderBy('id')
                ->paginate($pageSize, ['*'], 'page', $pageIndex);

            return response()->json($permissions);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Store a new permission
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name'       => 'required|string|max:255',
                'guard_name' => 'required|string|max:255',
            ]);

            $permission = Permission::create($validated);

            return response()->json($permission, 201);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Show a permission by ID
     */
    public function show($id)
    {
        try {
            $permission = Permission::findOrFail($id);
            return response()->json($permission);
        } catch (Exception $e) {
            return response()->json(['error' => 'Record not found'], 404);
        }
    }

    /**
     * Update a permission
     */
    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'name'       => 'sometimes|required|string|max:255',
                'guard_name' => 'sometimes|required|string|max:255',
            ]);

            $permission = Permission::findOrFail($id);
            $permission->update($validated);

            return response()->json($permission);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => 'Record not found or update failed'], 500);
        }
    }

    /**
     * Delete a permission
     */
    public function destroy($id)
    {
        try {
            $permission = Permission::findOrFail($id);
            $permission->delete();

            return response()->json(['message' => 'Record deleted successfully']);
        } catch (Exception $e) {
            return response()->json(['error' => 'Record not found'], 404);
        }
    }
}
