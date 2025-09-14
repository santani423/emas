<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Exception;

class JobController extends Controller
{
    /**
     * Display a listing of jobs with pagination.
     */
    public function index(Request $request)
    {
        try {
            // Validasi input pagination
            $validated = $request->validate([
                'pageIndex' => 'nullable|integer|min:1',
                'pageSize'  => 'nullable|integer|min:1|max:100',
            ]);

            $pageIndex = $validated['pageIndex'] ?? 1;
            $pageSize  = $validated['pageSize'] ?? 10;

            $query = DB::table('jobs');
            $total = $query->count();

            $jobs = $query
                ->offset(($pageIndex - 1) * $pageSize)
                ->limit($pageSize)
                ->get();

            return response()->json([
                'success' => true,
                'data'    => $jobs,
                'pagination' => [
                    'pageIndex' => $pageIndex,
                    'pageSize'  => $pageSize,
                    'total'     => $total,
                ]
            ], 200);

        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'errors' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Store a newly created job.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'queue'        => 'required|string|max:255',
                'payload'      => 'required|string',
                'attempts'     => 'required|integer|min:0',
                'reserved_at'  => 'nullable|integer',
                'available_at' => 'required|integer',
                'created_at'   => 'required|integer',
            ]);

            $id = DB::table('jobs')->insertGetId($validated);

            return response()->json(['success' => true, 'id' => $id], 201);

        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'errors' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Display a single job by ID.
     */
    public function show($id)
    {
        try {
            $job = DB::table('jobs')->find($id);

            if (!$job) {
                return response()->json(['success' => false, 'message' => 'Job not found'], 404);
            }

            return response()->json(['success' => true, 'data' => $job], 200);

        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Update a job.
     */
    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'queue'        => 'sometimes|string|max:255',
                'payload'      => 'sometimes|string',
                'attempts'     => 'sometimes|integer|min:0',
                'reserved_at'  => 'nullable|integer',
                'available_at' => 'sometimes|integer',
                'created_at'   => 'sometimes|integer',
            ]);

            $job = DB::table('jobs')->find($id);
            if (!$job) {
                return response()->json(['success' => false, 'message' => 'Job not found'], 404);
            }

            DB::table('jobs')->where('id', $id)->update($validated);

            return response()->json(['success' => true, 'message' => 'Job updated successfully'], 200);

        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'errors' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Remove a job.
     */
    public function destroy($id)
    {
        try {
            $job = DB::table('jobs')->find($id);
            if (!$job) {
                return response()->json(['success' => false, 'message' => 'Job not found'], 404);
            }

            DB::table('jobs')->where('id', $id)->delete();

            return response()->json(['success' => true, 'message' => 'Job deleted successfully'], 200);

        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
