<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Exception;

class SubscriptionController extends Controller
{
    /**
     * List subscriptions with pagination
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

            $data = Subscription::orderBy('id')
                ->paginate($pageSize, ['*'], 'page', $pageIndex);

            return response()->json($data);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Store a new subscription
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'school_id'      => 'required|integer|exists:schools,id',
                'package_id'     => 'required|integer|exists:packages,id',
                'name'           => 'required|string|max:255',
                'student_charge' => 'required|numeric|min:0',
                'staff_charge'   => 'required|numeric|min:0',
                'start_date'     => 'required|date',
                'end_date'       => 'required|date|after_or_equal:start_date',
                'package_type'   => 'required|integer',
                'no_of_students' => 'required|integer|min:0',
                'no_of_staffs'   => 'required|integer|min:0',
                'charges'        => 'required|numeric|min:0',
                'billing_cycle'  => 'required|integer|min:0',
            ]);

            $subscription = Subscription::create($validated);

            return response()->json($subscription, 201);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Show subscription by ID
     */
    public function show($id)
    {
        try {
            $subscription = Subscription::findOrFail($id);
            return response()->json($subscription);
        } catch (Exception $e) {
            return response()->json(['error' => 'Subscription not found'], 404);
        }
    }

    /**
     * Update a subscription
     */
    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'school_id'      => 'sometimes|required|integer|exists:schools,id',
                'package_id'     => 'sometimes|required|integer|exists:packages,id',
                'name'           => 'sometimes|required|string|max:255',
                'student_charge' => 'sometimes|required|numeric|min:0',
                'staff_charge'   => 'sometimes|required|numeric|min:0',
                'start_date'     => 'sometimes|required|date',
                'end_date'       => 'sometimes|required|date|after_or_equal:start_date',
                'package_type'   => 'sometimes|required|integer',
                'no_of_students' => 'sometimes|required|integer|min:0',
                'no_of_staffs'   => 'sometimes|required|integer|min:0',
                'charges'        => 'sometimes|required|numeric|min:0',
                'billing_cycle'  => 'sometimes|required|integer|min:0',
            ]);

            $subscription = Subscription::findOrFail($id);
            $subscription->update($validated);

            return response()->json($subscription);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => 'Subscription not found or update failed'], 500);
        }
    }

    /**
     * Delete a subscription
     */
    public function destroy($id)
    {
        try {
            $subscription = Subscription::findOrFail($id);
            $subscription->delete();

            return response()->json(['message' => 'Subscription deleted successfully']);
        } catch (Exception $e) {
            return response()->json(['error' => 'Subscription not found'], 404);
        }
    }
}
