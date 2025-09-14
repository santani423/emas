<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Addon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Exception;

class AddonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            // Pagination default 10
            $perPage = $request->get('per_page', 10);
            $addons = Addon::paginate($perPage);

            return view('addons.index', compact('addons'));
        } catch (Exception $e) {
            return back()->withErrors(['error' => 'Failed to fetch addons: ' . $e->getMessage()]);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            return view('addons.create');
        } catch (Exception $e) {
            return back()->withErrors(['error' => 'Failed to load create form: ' . $e->getMessage()]);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name'       => 'required|string|max:255',
                'price'      => 'required|numeric|min:0',
                'feature_id' => 'required|integer|unique:addons,feature_id',
                'status'     => 'required|boolean',
            ]);

            Addon::create($validated);

            return redirect()->route('addons.index')
                             ->with('success', 'Addon created successfully.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (Exception $e) {
            return back()->withErrors(['error' => 'Failed to create addon: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Addon $addon)
    {
        try {
            return view('addons.edit', compact('addon'));
        } catch (Exception $e) {
            return back()->withErrors(['error' => 'Failed to load edit form: ' . $e->getMessage()]);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Addon $addon)
    {
        try {
            $validated = $request->validate([
                'name'       => 'required|string|max:255',
                'price'      => 'required|numeric|min:0',
                'feature_id' => 'required|integer|unique:addons,feature_id,' . $addon->id,
                'status'     => 'required|boolean',
            ]);

            $addon->update($validated);

            return redirect()->route('addons.index')
                             ->with('success', 'Addon updated successfully.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (Exception $e) {
            return back()->withErrors(['error' => 'Failed to update addon: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Addon $addon)
    {
        try {
            if (!$addon) {
                return back()->withErrors(['error' => 'Addon not found']);
            }

            $addon->delete();

            return redirect()->route('addons.index')
                             ->with('success', 'Addon deleted successfully.');
        } catch (Exception $e) {
            return back()->withErrors(['error' => 'Failed to delete addon: ' . $e->getMessage()]);
        }
    }
}
