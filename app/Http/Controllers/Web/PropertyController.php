<?php

namespace App\Http\Controllers\Web;

use App\Enums\ListingType;
use App\Enums\PropertyStatus;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Inquiry;
use App\Models\Location;
use App\Models\Property;
use App\Models\PropertyCategory;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $query = Property::with(['category', 'location', 'coverImage'])->available();

        if ($request->filled('purpose')) {
            $query->where('listing_type', $request->purpose);
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('location')) {
            $query->where('location_id', $request->location);
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->filled('bedrooms')) {
            $query->where('bedrooms', '>=', $request->bedrooms);
        }

        if ($request->filled('q')) {
            $term = $request->q;
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                  ->orWhere('address', 'like', "%{$term}%")
                  ->orWhere('reference_code', 'like', "%{$term}%");
            });
        }

        $properties = $query->latest()->paginate(12)->withQueryString();

        $categories = PropertyCategory::whereNull('parent_id')->with('children')->get();
        $locations  = Location::where('type', 'district')->orderBy('name')->get();

        return view('web.properties.index', compact('properties', 'categories', 'locations'));
    }

    public function show(Property $property)
    {
        $property->load([
            'category',
            'location.parent',
            'images',
            'features',
            'agent.user',
        ]);

        $similarProperties = Property::with(['category', 'location', 'coverImage'])
            ->available()
            ->where('id', '!=', $property->id)
            ->where(function ($q) use ($property) {
                $q->where('category_id', $property->category_id)
                  ->orWhere('location_id', $property->location_id);
            })
            ->take(3)
            ->get();

        return view('web.properties.show', compact('property', 'similarProperties'));
    }

    public function bookViewing(Request $request, Property $property)
    {
        $request->validate([
            'full_name'    => 'required|string|max:150',
            'phone'        => 'required|string|max:20',
            'email'        => 'nullable|email',
            'scheduled_at' => 'required|date|after:now',
            'notes'        => 'nullable|string|max:500',
        ]);

        // Find or create customer record
        $customer = Customer::firstOrCreate(
            ['phone' => $request->phone],
            [
                'full_name'     => $request->full_name,
                'email'         => $request->email,
                'customer_type' => 'prospect',
            ]
        );

        Appointment::create([
            'property_id'    => $property->id,
            'customer_id'    => $customer->id,
            'customer_name'  => $request->full_name,
            'customer_phone' => $request->phone,
            'customer_email' => $request->email,
            'agent_id'       => $property->agent_id,
            'employee_id'    => $property->agent_id,
            'scheduled_at'   => $request->scheduled_at,
            'status'         => 'pending',
            'notes'          => $request->notes,
        ]);

        return back()->with('success', 'Viewing request submitted successfully! An agent will call you to confirm.');
    }
}
