<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\PropertyOwner;
use Illuminate\Http\Request;

class OwnerController extends Controller
{
    public function index(Request $request)
    {
        $query = PropertyOwner::with(['location', 'properties'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $owners = $query->paginate(15)->withQueryString();

        return view('admin.owners.index', compact('owners'));
    }

    public function create()
    {
        $locations = Location::whereIn('type', ['district', 'city'])->orderBy('name')->get();
        return view('admin.owners.create', compact('locations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name'       => 'required|string|max:150',
            'phone'           => 'required|string|max:20',
            'phone_secondary' => 'nullable|string|max:20',
            'email'           => 'nullable|email|max:150',
            'national_id'     => 'nullable|string|max:50',
            'address'         => 'nullable|string|max:255',
            'location_id'     => 'nullable|exists:locations,id',
            'notes'           => 'nullable|string',
        ]);

        $owner = PropertyOwner::create($validated);

        return redirect()->route('admin.owners.show', $owner)
            ->with('success', "Property owner '{$owner->full_name}' added successfully.");
    }

    public function show(PropertyOwner $owner)
    {
        $owner->load(['properties.category', 'properties.location', 'documents']);
        return view('admin.owners.show', compact('owner'));
    }

    public function edit(PropertyOwner $owner)
    {
        $locations = Location::whereIn('type', ['district', 'city'])->orderBy('name')->get();
        return view('admin.owners.edit', compact('owner', 'locations'));
    }

    public function update(Request $request, PropertyOwner $owner)
    {
        $validated = $request->validate([
            'full_name'       => 'required|string|max:150',
            'phone'           => 'required|string|max:20',
            'phone_secondary' => 'nullable|string|max:20',
            'email'           => 'nullable|email|max:150',
            'national_id'     => 'nullable|string|max:50',
            'address'         => 'nullable|string|max:255',
            'location_id'     => 'nullable|exists:locations,id',
            'notes'           => 'nullable|string',
        ]);
        $owner->update($validated);
        return redirect()->route('admin.owners.show', $owner)->with('success', "Owner updated.");
    }
}
