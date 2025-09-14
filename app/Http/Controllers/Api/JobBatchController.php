<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Exception;

class JobBatchController extends Controller
{
    /**
     * Get list of job batches with pagination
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

            $batches = DB::table('job_batches')
                ->paginate($pageSize, ['*'], 'page', $pageIndex);

            return response()->json($batches);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Show a job batch by id
     */
    public function show($id)
    {
        try {
            $batch = DB::table('job_batches')->where('id', $id)->first();

            if (!$batch) {
                return response()->json(['error' => 'Job batch not found'], 404);
            }

            return response()->json($batch);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Delete a job batch (not common, but for admin cleanup)
     */
    public function destroy($id)
    {
        try {
            $deleted = DB::table('job_batches')->where('id', $id)->delete();

            if (!$deleted) {
                return response()->json(['error' => 'Job batch not found'], 404);
            }

            return response()->json(['message' => 'Job batch deleted successfully']);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
