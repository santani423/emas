<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PaymentTransaction;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Exception;

class PaymentTransactionController extends Controller
{
    /**
     * List payment transactions with pagination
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

            $transactions = PaymentTransaction::orderBy('id')
                ->paginate($pageSize, ['*'], 'page', $pageIndex);

            return response()->json($transactions);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Store a new payment transaction
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'user_id'           => 'required|integer|exists:users,id',
                'amount'            => 'required|numeric|min:0',
                'payment_gateway'   => 'required|string|max:255',
                'order_id'          => 'nullable|string|max:255',
                'payment_id'        => 'nullable|string|max:255',
                'payment_signature' => 'nullable|string|max:255',
                'payment_status'    => 'required|in:failed,succeed,pending',
                'school_id'         => 'nullable|integer|exists:schools,id',
            ]);

            $transaction = PaymentTransaction::create($validated);

            return response()->json($transaction, 201);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Show a payment transaction by ID
     */
    public function show($id)
    {
        try {
            $transaction = PaymentTransaction::findOrFail($id);
            return response()->json($transaction);
        } catch (Exception $e) {
            return response()->json(['error' => 'Record not found'], 404);
        }
    }

    /**
     * Update a payment transaction
     */
    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'user_id'           => 'sometimes|required|integer|exists:users,id',
                'amount'            => 'sometimes|required|numeric|min:0',
                'payment_gateway'   => 'sometimes|required|string|max:255',
                'order_id'          => 'nullable|string|max:255',
                'payment_id'        => 'nullable|string|max:255',
                'payment_signature' => 'nullable|string|max:255',
                'payment_status'    => 'sometimes|required|in:failed,succeed,pending',
                'school_id'         => 'nullable|integer|exists:schools,id',
            ]);

            $transaction = PaymentTransaction::findOrFail($id);
            $transaction->update($validated);

            return response()->json($transaction);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => 'Record not found or update failed'], 500);
        }
    }

    /**
     * Delete a payment transaction
     */
    public function destroy($id)
    {
        try {
            $transaction = PaymentTransaction::findOrFail($id);
            $transaction->delete();

            return response()->json(['message' => 'Record deleted successfully']);
        } catch (Exception $e) {
            return response()->json(['error' => 'Record not found'], 404);
        }
    }
}
