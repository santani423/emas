<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Permission;
use Exception;

class ReferenceController extends Controller
{
    public function permissions(Request $request)
    {   
        try {
            // validasi optional
            $validator = Validator::make($request->all(), [
                'name'      => 'sometimes|string|max:255',
                'guard'     => 'sometimes|string|max:255',
                'pageIndex' => 'sometimes|integer|min:1',
                'pageSize'  => 'sometimes|integer|min:1|max:100',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Validation failed',
                    'errors'  => $validator->errors(),
                ], 422);
            }

            $query = Permission::query();

            // filter by name
            if ($request->filled('name')) {
                $query->where('name', 'like', '%' . $request->name . '%');
            }

            // filter by guard
            if ($request->filled('guard')) {
                $query->where('guard_name', $request->guard);
            }

            // pagination dengan pageIndex & pageSize
            $perPage   = $request->get('pageSize', 10);
            $pageIndex = $request->get('pageIndex', 1);

            $permissions = $query->paginate($perPage, ['*'], 'page', $pageIndex);

            return response()->json([
                'status' => 'success',
                'data'   => $permissions->items(),
                'meta'   => [
                    'pageIndex' => $permissions->currentPage(),
                    'pageSize'  => $permissions->perPage(),
                    'total'     => $permissions->total(),
                    'lastPage'  => $permissions->lastPage(),
                ]
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to load permissions',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
}
