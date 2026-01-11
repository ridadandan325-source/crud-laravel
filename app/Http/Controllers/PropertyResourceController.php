<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property; // هذا السطر المهم

class PropertyResourceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $properties = Property::all();
        return view('properties_resource.index', compact('properties'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('properties_resource.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'governorate' => 'required|string|max:255',
            'area' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'status' => 'required|in:available,sold',
            'description' => 'nullable|string',
        ]);

        Property::create($validated);

        return redirect()->route('properties-resource.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $property = Property::findOrFail($id);
        return view('properties_resource.show', compact('property'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $property = Property::findOrFail($id);
        return view('properties_resource.edit', compact('property'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'governorate' => 'required|string|max:255',
            'area' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'status' => 'required|in:available,sold',
            'description' => 'nullable|string',
        ]);

        $property = Property::findOrFail($id);
        $property->update($validated);

        return redirect()->route('properties-resource.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $property = Property::findOrFail($id);
        $property->delete();

        return redirect()->route('properties-resource.index');
    }
}
