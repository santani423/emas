<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AddonSubscription;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Exception;

class AddonSubscriptionController extends Controller
{
    /**
     * Display a listing of the resource with optional filters + pagination
     */
    public function index(Request $request)
    {
        try {
            // Validasi optional
            $request->validate([
                'school_id'  => 'nullable|integer|exists:schools,id',
                'status'     => 'nullable|in:0,1',
                'pageSize'   => 'nullable|integer|min:1',
                'pageIndex'  => 'nullable|integer|min:1',
            ]);

            $query = AddonSubscription::query();

            if ($request->filled('school_id')) {
                $query->where('school_id', $request->school_id);
            }

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            $pageSize  = $request->get('pageSize', 10);
            $pageIndex = $request->get('pageIndex', 1);

            $subscriptions = $query->paginate($pageSize, ['*'], 'page', $pageIndex);

            return response()->json([
                'status' => 'success',
                'data'   => $subscriptions->items(),
                'pagination' => [
                    'total'     => $subscriptions->total(),
                    'pageSize'  => (int) $pageSize,
                    'pageIndex' => (int) $pageIndex,
                    'lastPage'  => $subscriptions->lastPage(),
                ]
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validation failed',
                'errors'  => $e->errors()
            ], 422);
        } catch (Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to load addon subscriptions',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'subscription_id'        => 'nullable|exists:subscriptions,id',
                'school_id'              => 'required|exists:schools,id',
                'feature_id'             => 'required|exists:features,id',
                'price'                  => 'required|numeric|min:0',
                'start_date'             => 'required|date',
                'end_date'               => 'required|date|after_or_equal:start_date',
                'status'                 => 'required|in:0,1',
                'payment_transaction_id' => 'nullable|exists:payment_transactions,id',
            ]);

            $subscription = AddonSubscription::create($validated);

            return response()->json([
                'status' => 'success',
                'data'   => $subscription
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validation failed',
                'errors'  => $e->errors()
            ], 422);
        } catch (Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to create addon subscription',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            if (!is_numeric($id)) {
                return response()->json(['status' => 'error', 'message' => 'Invalid ID'], 422);
            }

            $subscription = AddonSubscription::find($id);

            if (!$subscription) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Addon Subscription not found'
                ], 404);
            }

            return response()->json([
                'status' => 'success',
                'data'   => $subscription
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to fetch addon subscription',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            if (!is_numeric($id)) {
                return response()->json(['status' => 'error', 'message' => 'Invalid ID'], 422);
            }

            $subscription = AddonSubscription::find($id);

            if (!$subscription) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Addon Subscription not found'
                ], 404);
            }

            $validated = $request->validate([
                'subscription_id'        => 'nullable|exists:subscriptions,id',
                'school_id'              => 'required|exists:schools,id',
                'feature_id'             => 'required|exists:features,id',
                'price'                  => 'required|numeric|min:0',
                'start_date'             => 'required|date',
                'end_date'               => 'required|date|after_or_equal:start_date',
                'status'                 => 'required|in:0,1',
                'payment_transaction_id' => 'nullable|exists:payment_transactions,id',
            ]);

            $subscription->update($validated);

            return response()->json([
                'status' => 'success',
                'data'   => $subscription
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validation failed',
                'errors'  => $e->errors()
            ], 422);
        } catch (Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to update addon subscription',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage (soft delete).
     */
    public function destroy($id)
    {
        try {
            if (!is_numeric($id)) {
                return response()->json(['status' => 'error', 'message' => 'Invalid ID'], 422);
            }

            $subscription = AddonSubscription::find($id);

            if (!$subscription) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Addon Subscription not found'
                ], 404);
            }

            $subscription->delete();

            return response()->json([
                'status'  => 'success',
                'message' => 'Addon Subscription deleted successfully'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to delete addon subscription',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}
