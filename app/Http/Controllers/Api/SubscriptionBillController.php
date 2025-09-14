<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionBill;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Exception;

class SubscriptionBillController extends Controller
{
    /**
     * List subscription bills with pagination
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

            $data = SubscriptionBill::orderBy('id')
                ->paginate($pageSize, ['*'], 'page', $pageIndex);

            return response()->json($data);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Store a new subscription bill
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'subscription_id'        => 'required|integer|exists:subscriptions,id',
                'description'            => 'nullable|string|max:255',
                'amount'                 => 'required|numeric|min:0',
                'total_student'          => 'required|integer|min:0',
                'total_staff'            => 'required|integer|min:0',
                'payment_transaction_id' => 'nullable|integer|exists:payment_transactions,id',
                'due_date'               => 'required|date',
                'school_id'              => 'required|integer|exists:schools,id',
            ]);

            $bill = SubscriptionBill::create($validated);

            return response()->json($bill, 201);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Show a subscription bill by ID
     */
    public function show($id)
    {
        try {
            $bill = SubscriptionBill::findOrFail($id);
            return response()->json($bill);
        } catch (Exception $e) {
            return response()->json(['error' => 'Record not found'], 404);
        }
    }

    /**
     * Update a subscription bill
     */
    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'subscription_id'        => 'sometimes|required|integer|exists:subscriptions,id',
                'description'            => 'nullable|string|max:255',
                'amount'                 => 'sometimes|required|numeric|min:0',
                'total_student'          => 'sometimes|required|integer|min:0',
                'total_staff'            => 'sometimes|required|integer|min:0',
                'payment_transaction_id' => 'nullable|integer|exists:payment_transactions,id',
                'due_date'               => 'sometimes|required|date',
                'school_id'              => 'sometimes|required|integer|exists:schools,id',
            ]);

            $bill = SubscriptionBill::findOrFail($id);
            $bill->update($validated);

            return response()->json($bill);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => 'Record not found or update failed'], 500);
        }
    }

    /**
     * Delete a subscription bill
     */
    public function destroy($id)
    {
        try {
            $bill = SubscriptionBill::findOrFail($id);
            $bill->delete();

            return response()->json(['message' => 'Record deleted successfully']);
        } catch (Exception $e) {
            return response()->json(['error' => 'Record not found'], 404);
        }
    }
}
