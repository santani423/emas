<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PaymentConfiguration;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Exception;

class PaymentConfigurationController extends Controller
{
    /**
     * List payment configurations with pagination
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

            $configs = PaymentConfiguration::orderBy('id')
                ->paginate($pageSize, ['*'], 'page', $pageIndex);

            return response()->json($configs);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Store a new payment configuration
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'payment_method'     => 'required|string|max:255',
                'api_key'            => 'required|string|max:255',
                'secret_key'         => 'required|string|max:255',
                'webhook_secret_key' => 'required|string|max:255',
                'bank_name'          => 'nullable|string|max:255',
                'account_name'       => 'nullable|string|max:255',
                'account_no'         => 'nullable|string|max:255',
                'currency_code'      => 'nullable|string|max:128',
                'status'             => 'required|integer|in:0,1',
                'school_id'          => 'nullable|integer|exists:schools,id',
            ]);

            $config = PaymentConfiguration::create($validated);

            return response()->json($config, 201);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Show a payment configuration by ID
     */
    public function show($id)
    {
        try {
            $config = PaymentConfiguration::findOrFail($id);
            return response()->json($config);
        } catch (Exception $e) {
            return response()->json(['error' => 'Record not found'], 404);
        }
    }

    /**
     * Update a payment configuration
     */
    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'payment_method'     => 'sometimes|required|string|max:255',
                'api_key'            => 'sometimes|required|string|max:255',
                'secret_key'         => 'sometimes|required|string|max:255',
                'webhook_secret_key' => 'sometimes|required|string|max:255',
                'bank_name'          => 'nullable|string|max:255',
                'account_name'       => 'nullable|string|max:255',
                'account_no'         => 'nullable|string|max:255',
                'currency_code'      => 'nullable|string|max:128',
                'status'             => 'sometimes|required|integer|in:0,1',
                'school_id'          => 'nullable|integer|exists:schools,id',
            ]);

            $config = PaymentConfiguration::findOrFail($id);
            $config->update($validated);

            return response()->json($config);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => 'Record not found or update failed'], 500);
        }
    }

    /**
     * Delete a payment configuration
     */
    public function destroy($id)
    {
        try {
            $config = PaymentConfiguration::findOrFail($id);
            $config->delete();

            return response()->json(['message' => 'Record deleted successfully']);
        } catch (Exception $e) {
            return response()->json(['error' => 'Record not found'], 404);
        }
    }
}
