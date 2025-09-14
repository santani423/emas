<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'search'    => 'nullable|string',
                'pageIndex' => 'nullable|integer|min:1',
                'pageSize'  => 'nullable|integer|min:1|max:100',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status'  => 'error',
                    'message' => $validator->errors(),
                ], 422);
            }

            $query = Staff::with('user');

            if ($request->has('search') && $request->search != '') {
                $query->where('qualification', 'like', '%' . $request->search . '%')
                      ->orWhereHas('user', function ($q) use ($request) {
                          $q->where('first_name', 'like', '%' . $request->search . '%')
                            ->orWhere('last_name', 'like', '%' . $request->search . '%')
                            ->orWhere('email', 'like', '%' . $request->search . '%');
                      });
            }

            $pageSize  = $request->input('pageSize', 10);
            $pageIndex = $request->input('pageIndex', 1);

            $staffs = $query->paginate($pageSize, ['*'], 'page', $pageIndex);

            return response()->json([
                'status' => 'success',
                'data'   => $staffs,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to fetch staffs',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id'       => 'required|exists:users,id',
            'qualification' => 'nullable|string|max:512',
            'salary'        => 'required|numeric|min:0',
            'joining_date'  => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $validator->errors()], 422);
        }

        $staff = Staff::create($request->all());

        return response()->json(['status' => 'success', 'data' => $staff], 201);
    }

    public function show($id)
    {
        $staff = Staff::with('user')->find($id);

        if (!$staff) {
            return response()->json(['status' => 'error', 'message' => 'Staff not found'], 404);
        }

        return response()->json(['status' => 'success', 'data' => $staff]);
    }

    public function update(Request $request, $id)
    {
        $staff = Staff::find($id);

        if (!$staff) {
            return response()->json(['status' => 'error', 'message' => 'Staff not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'user_id'       => 'sometimes|exists:users,id',
            'qualification' => 'nullable|string|max:512',
            'salary'        => 'sometimes|numeric|min:0',
            'joining_date'  => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $validator->errors()], 422);
        }

        $staff->update($request->all());

        return response()->json(['status' => 'success', 'data' => $staff]);
    }

    public function destroy($id)
    {
        $staff = Staff::find($id);

        if (!$staff) {
            return response()->json(['status' => 'error', 'message' => 'Staff not found'], 404);
        }

        $staff->delete();

        return response()->json(['status' => 'success', 'message' => 'Staff deleted successfully']);
    }
}
