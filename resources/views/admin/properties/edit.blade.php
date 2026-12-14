<x-layouts.admin>
    <x-slot:title>Edit {{ $property->title }}</x-slot:title>
    <x-slot:heading>Edit Property</x-slot:heading>
    <x-slot:subheading>Ref #{{ $property->reference_code }} &bull; {{ $property->title }}</x-slot:subheading>

    <form method="POST" action="{{ route('admin.properties.update', $property) }}" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT')

        <!-- 1. Primary Information Card -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
            <h3 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-4 mb-6">
                Basic Listing Information
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Title -->
                <div class="md:col-span-2 lg:col-span-3">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Property Title <span class="text-rose-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $property->title) }}" required 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-sm font-medium">
                </div>

                <!-- Category -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Category <span class="text-rose-500">*</span></label>
                    <select name="category_id" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-sm">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $property->category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Purpose -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Purpose <span class="text-rose-500">*</span></label>
                    <select name="listing_type" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-sm">
                        <option value="for_rent" {{ old('listing_type', $property->listing_type->value) === 'for_rent' ? 'selected' : '' }}>For Rent</option>
                        <option value="for_sale" {{ old('listing_type', $property->listing_type->value) === 'for_sale' ? 'selected' : '' }}>For Sale</option>
                    </select>
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Listing Status <span class="text-rose-500">*</span></label>
                    <select name="status" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-sm">
                        <option value="available" {{ old('status', $property->status->value) === 'available' ? 'selected' : '' }}>Available</option>
                        <option value="rented" {{ old('status', $property->status->value) === 'rented' ? 'selected' : '' }}>Rented</option>
                        <option value="sold" {{ old('status', $property->status->value) === 'sold' ? 'selected' : '' }}>Sold</option>
                        <option value="under_contract" {{ old('status', $property->status->value) === 'under_contract' ? 'selected' : '' }}>Under Contract</option>
                        <option value="maintenance" {{ old('status', $property->status->value) === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                    </select>
                </div>

                <!-- Description -->
                <div class="md:col-span-2 lg:col-span-3">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Full Description <span class="text-rose-500">*</span></label>
                    <textarea name="description" rows="4" required class="w-full p-4 rounded-xl border border-slate-200 text-sm">{{ old('description', $property->description) }}</textarea>
                </div>
            </div>
        </div>

        <!-- 2. Pricing -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
            <h3 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-4 mb-6">Pricing</h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Price <span class="text-rose-500">*</span></label>
                    <input type="number" step="0.01" name="price" value="{{ old('price', $property->price) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Currency <span class="text-rose-500">*</span></label>
                    <select name="currency" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                        <option value="USD" {{ old('currency', $property->currency) === 'USD' ? 'selected' : '' }}>USD ($)</option>
                        <option value="SOS" {{ old('currency', $property->currency) === 'SOS' ? 'selected' : '' }}>SOS</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Period</label>
                    <select name="price_period" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                        <option value="monthly" {{ old('price_period', $property->price_period) === 'monthly' ? 'selected' : '' }}>Per Month</option>
                        <option value="yearly" {{ old('price_period', $property->price_period) === 'yearly' ? 'selected' : '' }}>Per Year</option>
                        <option value="one_time" {{ old('price_period', $property->price_period) === 'one_time' ? 'selected' : '' }}>One-Time</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- 3. Specs -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
            <h3 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-4 mb-6">Specifications</h3>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-6">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Area (m²)</label>
                    <input type="number" step="0.01" name="area_sqm" value="{{ old('area_sqm', $property->area_sqm) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Bedrooms</label>
                    <input type="number" name="bedrooms" value="{{ old('bedrooms', $property->bedrooms) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Bathrooms</label>
                    <input type="number" name="bathrooms" value="{{ old('bathrooms', $property->bathrooms) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Floors</label>
                    <input type="number" name="floors" value="{{ old('floors', $property->floors) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Year Built</label>
                    <input type="number" name="year_built" value="{{ old('year_built', $property->year_built) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>
        </div>

        <!-- 4. Location -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
            <h3 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-4 mb-6">Location</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">District / City <span class="text-rose-500">*</span></label>
                    <select name="location_id" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ old('location_id', $property->location_id) == $loc->id ? 'selected' : '' }}>
                                {{ $loc->name }} ({{ $loc->type }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Street Address <span class="text-rose-500">*</span></label>
                    <input type="text" name="address" value="{{ old('address', $property->address) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>
        </div>

        <!-- 5. Features -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
            <h3 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-4 mb-6">Amenities</h3>
            @php $currentFeatures = $property->features->pluck('id')->toArray(); @endphp
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                @foreach($features as $feature)
                    <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer">
                        <input type="checkbox" name="features[]" value="{{ $feature->id }}" 
                               {{ in_array($feature->id, old('features', $currentFeatures)) ? 'checked' : '' }}
                               class="w-4 h-4 rounded text-blue-600 border-slate-300">
                        <span class="text-xs font-semibold text-slate-800">{{ $feature->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- 6. Ownership & Agent -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
            <h3 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-4 mb-6">Ownership & Assignment</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Owner</label>
                    <select name="owner_id" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                        <option value="">No Owner / Company Owned</option>
                        @foreach($owners as $owner)
                            <option value="{{ $owner->id }}" {{ old('owner_id', $property->owner_id) == $owner->id ? 'selected' : '' }}>
                                {{ $owner->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Assigned Agent</label>
                    <select name="agent_id" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                        <option value="">No Agent Assigned</option>
                        @foreach($agents as $agent)
                            <option value="{{ $agent->id }}" {{ old('agent_id', $property->agent_id) == $agent->id ? 'selected' : '' }}>
                                {{ $agent->user->name ?? 'Agent' }} ({{ $agent->position }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- 7. Additional Photos -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
            <h3 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-4 mb-6">Upload Additional Photos</h3>
            <input type="file" name="images[]" multiple accept="image/*" class="text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-blue-50 file:text-blue-700 cursor-pointer">
        </div>

        <!-- 8. Options & Submit -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8 flex items-center justify-between gap-6">
            <div class="flex items-center gap-6">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $property->is_featured) ? 'checked' : '' }} class="w-4 h-4 rounded text-blue-600 border-slate-300">
                    <span class="text-sm font-bold text-slate-800">Featured</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_verified" value="1" {{ old('is_verified', $property->is_verified) ? 'checked' : '' }} class="w-4 h-4 rounded text-blue-600 border-slate-300">
                    <span class="text-sm font-bold text-slate-800">Verified</span>
                </label>
            </div>

            <div class="flex items-center gap-4">
                <a href="{{ route('admin.properties.show', $property) }}" class="px-6 py-2.5 text-slate-600 hover:bg-slate-100 rounded-xl text-sm font-semibold">Cancel</a>
                <button type="submit" class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm rounded-xl shadow-lg transition">Update Property</button>
            </div>
        </div>
    </form>
</x-layouts.admin>
