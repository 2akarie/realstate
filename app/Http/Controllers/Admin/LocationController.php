<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LocationController extends Controller
{
    public function index()
    {
        $locations = Location::with(['parent.parent', 'properties'])
            ->orderBy('type')
            ->orderBy('name')
            ->paginate(20);

        $parents = Location::whereIn('type', ['country', 'region', 'city'])->orderBy('name')->get();

        return view('admin.locations.index', compact('locations', 'parents'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'parent_id' => 'nullable|exists:locations,id',
            'type'      => 'required|in:country,region,city,district,area',
            'name'      => 'required|string|max:100',
            'name_so'   => 'nullable|string|max:100',
            'name_ar'   => 'nullable|string|max:100',
            'latitude'  => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $validated['slug'] = Str::slug($request->name) . '-' . strtolower(Str::random(3));
        $validated['is_active'] = true;

        Location::create($validated);

        return back()->with('success', 'Location added successfully.');
    }
}
