<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Exception;

class ModelHasRoleController extends Controller
{
    /**
     * List model_has_roles with pagination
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

            $query = DB::table('model_has_roles');
            $total = $query->count();

            $data = $query
                ->offset(($pageIndex - 1) * $pageSize)
                ->limit($pageSize)
                ->get();

            return response()->json([
                'success' => true,
                'data' => $data,
                'pagination' => [
                    'pageIndex' => $pageIndex,
                    'pageSize'  => $pageSize,
                    'total'     => $total,
                ]
            ]);

        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'errors' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Assign a role to a model
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'role_id'    => 'required|integer',
                'model_type' => 'required|string|max:255',
                'model_id'   => 'required|integer',
            ]);

            DB::table('model_has_roles')->insert($validated);

            return response()->json(['success' => true, 'message' => 'Role assigned successfully'], 201);

        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'errors' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Show a role assignment by composite key
     */
    public function show($role_id, $model_type, $model_id)
    {
        try {
            $record = DB::table('model_has_roles')
                ->where('role_id', $role_id)
                ->where('model_type', $model_type)
                ->where('model_id', $model_id)
                ->first();

            if (!$record) {
                return response()->json(['success' => false, 'message' => 'Record not found'], 404);
            }

            return response()->json(['success' => true, 'data' => $record]);

        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Remove a role assignment by composite key
     */
    public function destroy($role_id, $model_type, $model_id)
    {
        try {
            $deleted = DB::table('model_has_roles')
                ->where('role_id', $role_id)
                ->where('model_type', $model_type)
                ->where('model_id', $model_id)
                ->delete();

            if (!$deleted) {
                return response()->json(['success' => false, 'message' => 'Record not found'], 404);
            }

            return response()->json(['success' => true, 'message' => 'Role removed successfully']);

        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
