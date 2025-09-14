<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\School;
use Exception;

class SchoolController extends Controller
{
    // List + Search + Pagination
    public function index(Request $request)
    {
        try {
            $query = School::query();

            // Optional search
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%$search%")
                      ->orWhere('address', 'LIKE', "%$search%")
                      ->orWhere('code', 'LIKE', "%$search%")
                      ->orWhere('domain', 'LIKE', "%$search%");
                });
            }

            // Pagination
            $pageSize  = $request->get('pageSize', 10);
            $pageIndex = $request->get('pageIndex', 1);

            $schools = $query->paginate($pageSize, ['*'], 'page', $pageIndex);

            return response()->json([
                'status' => 'success',
                'data'   => $schools->items(),
                'pagination' => [
                    'total'        => $schools->total(),
                    'pageSize'     => (int) $pageSize,
                    'pageIndex'    => (int) $pageIndex,
                    'lastPage'     => $schools->lastPage(),
                ]
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to load schools',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    // Detail
    public function show($id)
    {
        $school = School::find($id);

        if (!$school) {
            return response()->json(['status' => 'error', 'message' => 'School not found'], 404);
        }

        return response()->json(['status' => 'success', 'data' => $school]);
    }

    // Create
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'address'       => 'required|string|max:255',
            'support_phone' => 'required|string|max:255',
            'support_email' => 'required|email|max:255',
            'tagline'       => 'nullable|string|max:255',
            'logo'          => 'nullable|string|max:255',
            'admin_id'      => 'nullable|integer|exists:users,id',
            'status'        => 'required|integer',
            'domain'        => 'nullable|string|max:255',
            'database_name' => 'nullable|string|max:255',
            'code'          => 'nullable|string|max:255',
        ]);

        $school = School::create($validated);

        return response()->json(['status' => 'success', 'data' => $school], 201);
    }

    // Update
    public function update(Request $request, $id)
    {
        $school = School::find($id);

        if (!$school) {
            return response()->json(['status' => 'error', 'message' => 'School not found'], 404);
        }

        $validated = $request->validate([
            'name'          => 'sometimes|required|string|max:255',
            'address'       => 'sometimes|required|string|max:255',
            'support_phone' => 'sometimes|required|string|max:255',
            'support_email' => 'sometimes|required|email|max:255',
            'tagline'       => 'nullable|string|max:255',
            'logo'          => 'nullable|string|max:255',
            'admin_id'      => 'nullable|integer|exists:users,id',
            'status'        => 'sometimes|required|integer',
            'domain'        => 'nullable|string|max:255',
            'database_name' => 'nullable|string|max:255',
            'code'          => 'nullable|string|max:255',
        ]);

        $school->update($validated);

        return response()->json(['status' => 'success', 'data' => $school]);
    }

    // Soft Delete
    public function destroy($id)
    {
        $school = School::find($id);

        if (!$school) {
            return response()->json(['status' => 'error', 'message' => 'School not found'], 404);
        }

        $school->delete();

        return response()->json(['status' => 'success', 'message' => 'School deleted successfully']);
    }
}
