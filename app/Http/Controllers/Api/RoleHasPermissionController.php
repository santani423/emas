<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Exception;

class RoleHasPermissionController extends Controller
{
    /**
     * List role-permission relations with pagination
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

            $relations = DB::table('role_has_permissions')
                ->orderBy('role_id')
                ->paginate($pageSize, ['*'], 'page', $pageIndex);

            return response()->json($relations);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Store a new role-permission relation
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'role_id'       => 'required|integer|exists:roles,id',
                'permission_id' => 'required|integer|exists:permissions,id',
            ]);

            // Check if relation already exists
            $exists = DB::table('role_has_permissions')
                ->where('role_id', $validated['role_id'])
                ->where('permission_id', $validated['permission_id'])
                ->exists();

            if ($exists) {
                return response()->json(['error' => 'Relation already exists'], 422);
            }

            DB::table('role_has_permissions')->insert($validated);

            return response()->json(['message' => 'Relation created successfully']);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Show a role-permission relation
     */
    public function show($role_id, $permission_id)
    {
        try {
            $relation = DB::table('role_has_permissions')
                ->where('role_id', $role_id)
                ->where('permission_id', $permission_id)
                ->first();

            if (!$relation) {
                return response()->json(['error' => 'Relation not found'], 404);
            }

            return response()->json($relation);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Delete a role-permission relation
     */
    public function destroy($role_id, $permission_id)
    {
        try {
            $deleted = DB::table('role_has_permissions')
                ->where('role_id', $role_id)
                ->where('permission_id', $permission_id)
                ->delete();

            if ($deleted) {
                return response()->json(['message' => 'Relation deleted successfully']);
            } else {
                return response()->json(['error' => 'Relation not found'], 404);
            }
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
