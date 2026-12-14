<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ListingType;
use App\Enums\PropertyStatus;
use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Location;
use App\Models\Property;
use App\Models\PropertyCategory;
use App\Models\PropertyFeature;
use App\Models\PropertyImage;
use App\Models\PropertyOwner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Enum;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $query = Property::with(['category', 'location', 'coverImage', 'owner', 'agent'])
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('reference_code', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        if ($request->filled('listing_type')) {
            $query->where('listing_type', $request->listing_type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }

        $properties = $query->paginate(12)->withQueryString();

        $categories = PropertyCategory::whereNull('parent_id')->with('children')->get();
        $locations  = Location::where('type', 'district')->orWhere('type', 'city')->orderBy('name')->get();

        return view('admin.properties.index', compact('properties', 'categories', 'locations'));
    }

    public function create()
    {
        $categories = PropertyCategory::whereNotNull('parent_id')->orderBy('name')->get();
        if ($categories->isEmpty()) {
            $categories = PropertyCategory::all();
        }
        $locations  = Location::whereIn('type', ['district', 'city'])->orderBy('name')->get();
        $features   = PropertyFeature::orderBy('name')->get();
        $owners     = PropertyOwner::orderBy('full_name')->get();
        $agents     = Employee::with('user')->orderBy('position')->get();

        return view('admin.properties.create', compact('categories', 'locations', 'features', 'owners', 'agents'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'            => 'required|string|max:200',
            'description'      => 'required|string',
            'description_so'   => 'nullable|string',
            'description_ar'   => 'nullable|string',
            'category_id'      => 'required|exists:property_categories,id',
            'listing_type'     => ['required', new Enum(ListingType::class)],
            'status'           => ['required', new Enum(PropertyStatus::class)],
            'area_sqm'         => 'nullable|numeric|min:0',
            'bedrooms'         => 'nullable|integer|min:0|max:50',
            'bathrooms'        => 'nullable|integer|min:0|max:50',
            'floors'           => 'nullable|integer|min:0|max:100',
            'year_built'       => 'nullable|integer|min:1900|max:' . (date('Y') + 5),
            'price'            => 'required|numeric|min:0',
            'currency'         => 'required|string|in:USD,SOS',
            'price_period'     => 'nullable|string|in:monthly,yearly,one_time',
            'location_id'      => 'required|exists:locations,id',
            'address'          => 'required|string|max:255',
            'latitude'         => 'nullable|numeric',
            'longitude'        => 'nullable|numeric',
            'owner_id'         => 'nullable|exists:property_owners,id',
            'agent_id'         => 'nullable|exists:employees,id',
            'is_featured'      => 'nullable|boolean',
            'is_verified'      => 'nullable|boolean',
            'publish_now'      => 'nullable|boolean',
            'features'         => 'nullable|array',
            'images.*'         => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        DB::beginTransaction();
        try {
            $validated['is_featured'] = $request->boolean('is_featured');
            $validated['is_verified'] = $request->boolean('is_verified');
            if ($request->boolean('publish_now')) {
                $validated['published_at'] = now();
            }

            $property = Property::create($validated);

            // Sync Features
            if ($request->filled('features')) {
                $featureData = [];
                foreach ($request->features as $featureId) {
                    $featureData[$featureId] = ['value' => '1'];
                }
                $property->features()->sync($featureData);
            }

            // Handle Image Uploads
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $imageFile) {
                    $path = $imageFile->store('properties/' . $property->id, 'public');
                    PropertyImage::create([
                        'property_id' => $property->id,
                        'path'        => $path,
                        'is_cover'    => $index === 0, // first image as cover by default
                        'sort_order'  => $index,
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('admin.properties.show', $property)
                ->with('success', "Property '{$property->title}' created successfully with code #{$property->reference_code}!");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Error saving property: ' . $e->getMessage());
        }
    }

    public function show(Property $property)
    {
        $property->load([
            'category',
            'location.parent',
            'images',
            'videos',
            'features',
            'owner',
            'agent.user',
            'rentalContracts.customer',
            'saleContracts.customer',
            'appointments.customer',
        ]);

        return view('admin.properties.show', compact('property'));
    }

    public function edit(Property $property)
    {
        $categories = PropertyCategory::whereNotNull('parent_id')->orderBy('name')->get();
        if ($categories->isEmpty()) {
            $categories = PropertyCategory::all();
        }
        $locations  = Location::whereIn('type', ['district', 'city'])->orderBy('name')->get();
        $features   = PropertyFeature::orderBy('name')->get();
        $owners     = PropertyOwner::orderBy('full_name')->get();
        $agents     = Employee::with('user')->orderBy('position')->get();

        $property->load(['images', 'features']);

        return view('admin.properties.edit', compact('property', 'categories', 'locations', 'features', 'owners', 'agents'));
    }

    public function update(Request $request, Property $property)
    {
        $validated = $request->validate([
            'title'            => 'required|string|max:200',
            'description'      => 'required|string',
            'description_so'   => 'nullable|string',
            'description_ar'   => 'nullable|string',
            'category_id'      => 'required|exists:property_categories,id',
            'listing_type'     => ['required', new Enum(ListingType::class)],
            'status'           => ['required', new Enum(PropertyStatus::class)],
            'area_sqm'         => 'nullable|numeric|min:0',
            'bedrooms'         => 'nullable|integer|min:0|max:50',
            'bathrooms'        => 'nullable|integer|min:0|max:50',
            'floors'           => 'nullable|integer|min:0|max:100',
            'year_built'       => 'nullable|integer|min:1900|max:' . (date('Y') + 5),
            'price'            => 'required|numeric|min:0',
            'currency'         => 'required|string|in:USD,SOS',
            'price_period'     => 'nullable|string|in:monthly,yearly,one_time',
            'location_id'      => 'required|exists:locations,id',
            'address'          => 'required|string|max:255',
            'latitude'         => 'nullable|numeric',
            'longitude'        => 'nullable|numeric',
            'owner_id'         => 'nullable|exists:property_owners,id',
            'agent_id'         => 'nullable|exists:employees,id',
            'is_featured'      => 'nullable|boolean',
            'is_verified'      => 'nullable|boolean',
            'features'         => 'nullable|array',
            'images.*'         => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        DB::beginTransaction();
        try {
            $validated['is_featured'] = $request->boolean('is_featured');
            $validated['is_verified'] = $request->boolean('is_verified');

            $property->update($validated);

            // Sync features
            $featureData = [];
            if ($request->filled('features')) {
                foreach ($request->features as $featureId) {
                    $featureData[$featureId] = ['value' => '1'];
                }
            }
            $property->features()->sync($featureData);

            // New image uploads
            if ($request->hasFile('images')) {
                $maxSort = (int) $property->images()->max('sort_order');
                foreach ($request->file('images') as $index => $imageFile) {
                    $path = $imageFile->store('properties/' . $property->id, 'public');
                    PropertyImage::create([
                        'property_id' => $property->id,
                        'path'        => $path,
                        'is_cover'    => $property->images()->count() === 0,
                        'sort_order'  => $maxSort + $index + 1,
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('admin.properties.show', $property)
                ->with('success', 'Property updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Error updating property: ' . $e->getMessage());
        }
    }

    public function destroy(Property $property)
    {
        $property->delete();
        return redirect()->route('admin.properties.index')->with('success', 'Property deleted successfully.');
    }

    public function toggleFeatured(Property $property)
    {
        $property->update(['is_featured' => ! $property->is_featured]);
        return back()->with('success', 'Featured status updated.');
    }

    public function setCoverImage(Property $property, PropertyImage $image)
    {
        $property->images()->update(['is_cover' => false]);
        $image->update(['is_cover' => true]);
        return back()->with('success', 'Cover photo updated.');
    }

    public function deleteImage(PropertyImage $image)
    {
        Storage::disk('public')->delete($image->path);
        $image->delete();
        return back()->with('success', 'Photo removed.');
    }
}
