<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionFeature;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Exception;

class SubscriptionFeatureController extends Controller
{
    /**
     * List subscription features with pagination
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

            $data = SubscriptionFeature::orderBy('id')
                ->paginate($pageSize, ['*'], 'page', $pageIndex);

            return response()->json($data);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Store a new subscription feature
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'subscription_id' => 'required|integer|exists:subscriptions,id',
                'feature_id'      => 'required|integer|exists:features,id',
            ]);

            $record = SubscriptionFeature::create($validated);

            return response()->json($record, 201);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Show a subscription feature by ID
     */
    public function show($id)
    {
        try {
            $record = SubscriptionFeature::findOrFail($id);
            return response()->json($record);
        } catch (Exception $e) {
            return response()->json(['error' => 'Record not found'], 404);
        }
    }

    /**
     * Update a subscription feature
     */
    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'subscription_id' => 'sometimes|required|integer|exists:subscriptions,id',
                'feature_id'      => 'sometimes|required|integer|exists:features,id',
            ]);

            $record = SubscriptionFeature::findOrFail($id);
            $record->update($validated);

            return response()->json($record);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => 'Record not found or update failed'], 500);
        }
    }

    /**
     * Delete a subscription feature
     */
    public function destroy($id)
    {
        try {
            $record = SubscriptionFeature::findOrFail($id);
            $record->delete();

            return response()->json(['message' => 'Record deleted successfully']);
        } catch (Exception $e) {
            return response()->json(['error' => 'Record not found'], 404);
        }
    }
}
