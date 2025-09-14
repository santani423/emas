<?php 
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Exception;

class UserController extends Controller
{
    // ✅ GET List Users dengan Search + Pagination
    public function index(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'search'    => 'sometimes|string|max:255',
                'pageIndex' => 'sometimes|integer|min:1',
                'pageSize'  => 'sometimes|integer|min:1|max:100',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $query = User::query();

            // Search (first_name, last_name, email, mobile)
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('first_name', 'like', "%$search%")
                      ->orWhere('last_name', 'like', "%$search%")
                      ->orWhere('email', 'like', "%$search%")
                      ->orWhere('mobile', 'like', "%$search%");
                });
            }

            // Pagination
            $perPage   = $request->get('pageSize', 10);
            $pageIndex = $request->get('pageIndex', 1);

            $users = $query->paginate($perPage, ['*'], 'page', $pageIndex);

            return response()->json([
                'status' => 'success',
                'data'   => $users->items(),
                'meta'   => [
                    'pageIndex' => $users->currentPage(),
                    'pageSize'  => $users->perPage(),
                    'total'     => $users->total(),
                    'lastPage'  => $users->lastPage(),
                ]
            ]);
        } catch (Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    // ✅ GET Detail User
    public function show($id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'User not found'], 404);
        }
        return response()->json(['status' => 'success', 'data' => $user]);
    }

    // ✅ CREATE User
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:128',
            'last_name'  => 'required|string|max:128',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|string|min:6',
            'mobile'     => 'nullable|string|max:255',
            'gender'     => 'nullable|string|max:16',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
        }

        $user = User::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'password'   => bcrypt($request->password),
            'mobile'     => $request->mobile,
            'gender'     => $request->gender,
        ]);

        return response()->json(['status' => 'success', 'data' => $user], 201);
    }

    // ✅ UPDATE User
    public function update(Request $request, $id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'User not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'first_name' => 'sometimes|string|max:128',
            'last_name'  => 'sometimes|string|max:128',
            'email'      => 'sometimes|email|unique:users,email,' . $id,
            'password'   => 'sometimes|string|min:6',
            'mobile'     => 'nullable|string|max:255',
            'gender'     => 'nullable|string|max:16',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
        }

        $data = $request->only(['first_name', 'last_name', 'email', 'mobile', 'gender']);
        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }

        $user->update($data);

        return response()->json(['status' => 'success', 'data' => $user]);
    }

    // ✅ DELETE User (Soft Delete)
    public function destroy($id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'User not found'], 404);
        }

        $user->delete();
        return response()->json(['status' => 'success', 'message' => 'User deleted successfully']);
    }
}
