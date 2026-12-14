<x-layouts.admin>
    <x-slot:title>Add New Property</x-slot:title>
    <x-slot:heading>Create Property Listing</x-slot:heading>
    <x-slot:subheading>Add a new residential, commercial, or land listing to the system</x-slot:subheading>

    <form method="POST" action="{{ route('admin.properties.store') }}" enctype="multipart/form-data" class="space-y-8">
        @csrf

        <!-- 1. Primary Information Card -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
            <h3 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-4 mb-6 flex items-center gap-2">
                <span class="w-7 h-7 rounded-lg bg-blue-100 text-blue-700 text-xs font-bold flex items-center justify-center">1</span>
                Basic Listing Information
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Title -->
                <div class="md:col-span-2 lg:col-span-3">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Property Title <span class="text-rose-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title') }}" required 
                           placeholder="e.g. Modern 4-Bedroom Luxury Villa with Garden" 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-sm font-medium">
                    @error('title') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Category -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Category <span class="text-rose-500">*</span></label>
                    <select name="category_id" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-sm">
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Purpose -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Purpose / Listing Type <span class="text-rose-500">*</span></label>
                    <select name="listing_type" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-sm">
                        <option value="for_rent" {{ old('listing_type') === 'for_rent' ? 'selected' : '' }}>For Rent</option>
                        <option value="for_sale" {{ old('listing_type') === 'for_sale' ? 'selected' : '' }}>For Sale</option>
                    </select>
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Listing Status <span class="text-rose-500">*</span></label>
                    <select name="status" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-sm">
                        <option value="available" {{ old('status', 'available') === 'available' ? 'selected' : '' }}>Available</option>
                        <option value="rented" {{ old('status') === 'rented' ? 'selected' : '' }}>Rented</option>
                        <option value="sold" {{ old('status') === 'sold' ? 'selected' : '' }}>Sold</option>
                        <option value="under_contract" {{ old('status') === 'under_contract' ? 'selected' : '' }}>Under Contract</option>
                        <option value="maintenance" {{ old('status') === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                    </select>
                </div>

                <!-- Description -->
                <div class="md:col-span-2 lg:col-span-3">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Full Description <span class="text-rose-500">*</span></label>
                    <textarea name="description" rows="4" required 
                              placeholder="Describe the property architecture, neighborhood, utilities, security, and highlights..." 
                              class="w-full p-4 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-sm font-normal">{{ old('description') }}</textarea>
                    @error('description') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <!-- 2. Pricing & Financials -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
            <h3 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-4 mb-6 flex items-center gap-2">
                <span class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 text-xs font-bold flex items-center justify-center">2</span>
                Pricing & Valuation
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <!-- Price -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Price <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <input type="number" step="0.01" name="price" value="{{ old('price') }}" required 
                               placeholder="1500" 
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-sm font-semibold">
                    </div>
                    @error('price') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Currency -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Currency <span class="text-rose-500">*</span></label>
                    <select name="currency" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-sm">
                        <option value="USD" {{ old('currency', 'USD') === 'USD' ? 'selected' : '' }}>USD ($)</option>
                        <option value="SOS" {{ old('currency') === 'SOS' ? 'selected' : '' }}>SOS (Somali Shilling)</option>
                    </select>
                </div>

                <!-- Rent Period -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Rental Frequency (if rent)</label>
                    <select name="price_period" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-sm">
                        <option value="monthly" {{ old('price_period', 'monthly') === 'monthly' ? 'selected' : '' }}>Per Month</option>
                        <option value="yearly" {{ old('price_period') === 'yearly' ? 'selected' : '' }}>Per Year</option>
                        <option value="one_time" {{ old('price_period') === 'one_time' ? 'selected' : '' }}>One-Time (Sale)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- 3. Specifications & Dimensions -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
            <h3 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-4 mb-6 flex items-center gap-2">
                <span class="w-7 h-7 rounded-lg bg-indigo-100 text-indigo-700 text-xs font-bold flex items-center justify-center">3</span>
                Specifications & Dimensions
            </h3>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-6">
                <!-- Area -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Area (m²)</label>
                    <input type="number" step="0.01" name="area_sqm" value="{{ old('area_sqm') }}" placeholder="250" 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>

                <!-- Bedrooms -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Bedrooms</label>
                    <input type="number" name="bedrooms" value="{{ old('bedrooms') }}" placeholder="4" 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>

                <!-- Bathrooms -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Bathrooms</label>
                    <input type="number" name="bathrooms" value="{{ old('bathrooms') }}" placeholder="3" 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>

                <!-- Floors -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Floors / Stories</label>
                    <input type="number" name="floors" value="{{ old('floors', 1) }}" placeholder="2" 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>

                <!-- Year Built -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Year Built</label>
                    <input type="number" name="year_built" value="{{ old('year_built', date('Y')) }}" placeholder="{{ date('Y') }}" 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>
        </div>

        <!-- 4. Location & Address -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
            <h3 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-4 mb-6 flex items-center gap-2">
                <span class="w-7 h-7 rounded-lg bg-amber-100 text-amber-700 text-xs font-bold flex items-center justify-center">4</span>
                Location & Coordinates
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Location City/District -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">District / City <span class="text-rose-500">*</span></label>
                    <select name="location_id" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-sm">
                        <option value="">Select District</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ old('location_id') == $loc->id ? 'selected' : '' }}>
                                {{ $loc->name }} ({{ $loc->type }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Street Address -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Street Address <span class="text-rose-500">*</span></label>
                    <input type="text" name="address" value="{{ old('address') }}" required 
                           placeholder="e.g. Maka Al Mukarama Road, Near KM4" 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>

                <!-- Coordinates -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Latitude (optional)</label>
                    <input type="number" step="any" name="latitude" value="{{ old('latitude', '2.0386') }}" placeholder="2.0386" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Longitude (optional)</label>
                    <input type="number" step="any" name="longitude" value="{{ old('longitude', '45.3166') }}" placeholder="45.3166" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>
        </div>

        <!-- 5. Features & Amenities -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
            <h3 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-4 mb-6 flex items-center gap-2">
                <span class="w-7 h-7 rounded-lg bg-purple-100 text-purple-700 text-xs font-bold flex items-center justify-center">5</span>
                Amenities & Features
            </h3>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                @foreach($features as $feature)
                    <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 hover:border-blue-400 hover:bg-blue-50/30 cursor-pointer transition">
                        <input type="checkbox" name="features[]" value="{{ $feature->id }}" 
                               {{ is_array(old('features')) && in_array($feature->id, old('features')) ? 'checked' : '' }}
                               class="w-4 h-4 rounded text-blue-600 focus:ring-blue-500 border-slate-300">
                        <span class="text-xs font-semibold text-slate-800">{{ $feature->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- 6. Ownership & Assignment -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
            <h3 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-4 mb-6 flex items-center gap-2">
                <span class="w-7 h-7 rounded-lg bg-cyan-100 text-cyan-700 text-xs font-bold flex items-center justify-center">6</span>
                Ownership & Assignment
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Owner -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Property Owner</label>
                    <select name="owner_id" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                        <option value="">No Owner / Company Owned</option>
                        @foreach($owners as $owner)
                            <option value="{{ $owner->id }}" {{ old('owner_id') == $owner->id ? 'selected' : '' }}>
                                {{ $owner->full_name }} ({{ $owner->phone }})
                            </option>
                        @endforeach
                    </select>
                    <p class="text-[11px] text-slate-400 mt-1">If the property is managed for an external landlord</p>
                </div>

                <!-- Agent -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Assigned Agent</label>
                    <select name="agent_id" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                        <option value="">Select Agent</option>
                        @foreach($agents as $agent)
                            <option value="{{ $agent->id }}" {{ old('agent_id') == $agent->id ? 'selected' : '' }}>
                                {{ $agent->user->name ?? 'Agent' }} ({{ $agent->position }})
                            </option>
                        @endforeach
                    </select>
                    <p class="text-[11px] text-slate-400 mt-1">Agent responsible for viewings and negotiations</p>
                </div>
            </div>
        </div>

        <!-- 7. Photos & Media -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
            <h3 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-4 mb-6 flex items-center gap-2">
                <span class="w-7 h-7 rounded-lg bg-rose-100 text-rose-700 text-xs font-bold flex items-center justify-center">7</span>
                Property Photos
            </h3>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Upload Photos</label>
                <div class="border-2 border-dashed border-slate-300 hover:border-blue-500 rounded-2xl p-8 text-center transition">
                    <svg class="w-12 h-12 mx-auto text-slate-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <p class="text-sm font-semibold text-slate-700">Drag and drop images, or click to browse</p>
                    <p class="text-xs text-slate-400 mt-1">Supports JPEG, PNG, WEBP up to 5MB each. First uploaded photo will be set as cover.</p>
                    <input type="file" name="images[]" multiple accept="image/*" class="mt-4 text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                </div>
            </div>
        </div>

        <!-- 8. Badges & Publishing -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8 flex flex-col sm:flex-row items-center justify-between gap-6">
            <div class="flex flex-wrap items-center gap-6">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} class="w-4 h-4 rounded text-blue-600 focus:ring-blue-500 border-slate-300">
                    <span class="text-sm font-bold text-slate-800">Featured Listing</span>
                </label>

                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_verified" value="1" {{ old('is_verified', 1) ? 'checked' : '' }} class="w-4 h-4 rounded text-blue-600 focus:ring-blue-500 border-slate-300">
                    <span class="text-sm font-bold text-slate-800">Verified by Company</span>
                </label>

                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="publish_now" value="1" checked class="w-4 h-4 rounded text-blue-600 focus:ring-blue-500 border-slate-300">
                    <span class="text-sm font-bold text-slate-800">Publish to Website Now</span>
                </label>
            </div>

            <div class="flex items-center gap-4 w-full sm:w-auto">
                <a href="{{ route('admin.properties.index') }}" class="px-6 py-2.5 text-slate-600 hover:bg-slate-100 rounded-xl text-sm font-semibold transition text-center flex-1 sm:flex-none">
                    Cancel
                </a>
                <button type="submit" class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm rounded-xl shadow-lg shadow-blue-500/20 transition text-center flex-1 sm:flex-none">
                    Save Property Listing
                </button>
            </div>
        </div>
    </form>
</x-layouts.admin>
