<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property; //  ربط الكنترولر بالموديل

class PropertyController extends Controller
{
    // عرض كل العقارات
    public function index()
    {
        //  جلب البيانات من جدول properties
        $properties = Property::all();

        //  إرسال البيانات ل view
        return view('properties.index', compact('properties'));
    }
    public function create()
{
    return view('properties.create');
}

public function store(Request $request)
{
    // 1) Validation
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'governorate' => 'required|string|max:255',
        'area' => 'required|string|max:255',
        'price' => 'required|numeric|min:0',
        'status' => 'required|in:available,sold',
        'description' => 'nullable|string',
    ]);

    // 2) Save to DB
    Property::create($validated);

    // 3) Redirect using route name
    return redirect()->route('properties.index');
}

public function edit($id)
{
    $property = Property::findOrFail($id);
    return view('properties.edit', compact('property'));
}

public function update(Request $request, $id)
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

    return redirect()->route('properties.index');
}

public function show($id)
{
    $property = Property::findOrFail($id);
    return view('properties.show', compact('property'));
}

public function destroy($id)
{
    $property = Property::findOrFail($id);
    $property->delete();

    return redirect()->route('properties.index');
}


}
