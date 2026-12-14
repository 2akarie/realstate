<x-layouts.web>
    <x-slot:title>Browse Properties in Somalia</x-slot:title>

    <div class="bg-slate-900 text-white py-12 px-4 sm:px-8 border-b border-slate-800">
        <div class="max-w-7xl mx-auto">
            <h1 class="text-3xl font-extrabold tracking-tight">Explore Property Listings</h1>
            <p class="text-sm text-slate-400 mt-1">Discover residential, commercial, and land properties across Somalia</p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-8 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Left Filter Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs sticky top-28">
                    <h3 class="text-base font-bold text-slate-900 mb-4 pb-3 border-b border-slate-100 flex items-center justify-between">
                        <span>Filter Search</span>
                        <a href="{{ route('properties.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">Reset</a>
                    </h3>

                    <form method="GET" action="{{ route('properties.index') }}" class="space-y-4">
                        <!-- Purpose -->
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Purpose</label>
                            <select name="purpose" class="w-full px-3 py-2 text-sm rounded-xl border border-slate-200">
                                <option value="">All (Rent & Sale)</option>
                                <option value="for_rent" {{ request('purpose') === 'for_rent' ? 'selected' : '' }}>For Rent</option>
                                <option value="for_sale" {{ request('purpose') === 'for_sale' ? 'selected' : '' }}>For Sale</option>
                            </select>
                        </div>

                        <!-- Category -->
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Property Type</label>
                            <select name="category" class="w-full px-3 py-2 text-sm rounded-xl border border-slate-200">
                                <option value="">All Categories</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Location -->
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">District / City</label>
                            <select name="location" class="w-full px-3 py-2 text-sm rounded-xl border border-slate-200">
                                <option value="">All Districts</option>
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->id }}" {{ request('location') == $loc->id ? 'selected' : '' }}>{{ $loc->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Bedrooms -->
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Min Bedrooms</label>
                            <select name="bedrooms" class="w-full px-3 py-2 text-sm rounded-xl border border-slate-200">
                                <option value="">Any</option>
                                <option value="1" {{ request('bedrooms') == '1' ? 'selected' : '' }}>1+ Bed</option>
                                <option value="2" {{ request('bedrooms') == '2' ? 'selected' : '' }}>2+ Beds</option>
                                <option value="3" {{ request('bedrooms') == '3' ? 'selected' : '' }}>3+ Beds</option>
                                <option value="4" {{ request('bedrooms') == '4' ? 'selected' : '' }}>4+ Beds</option>
                            </select>
                        </div>

                        <!-- Price Range -->
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Max Price (USD)</label>
                            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max Budget" class="w-full px-3 py-2 text-sm rounded-xl border border-slate-200">
                        </div>

                        <button type="submit" class="w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm rounded-xl shadow-md transition">
                            Apply Filters
                        </button>
                    </form>
                </div>
            </div>

            <!-- Properties Grid -->
            <div class="lg:col-span-3">
                <div class="flex items-center justify-between mb-6">
                    <span class="text-xs font-bold text-slate-500 uppercase">{{ $properties->total() }} Properties Available</span>
                </div>

                @if($properties->isEmpty())
                    <div class="py-16 text-center bg-white rounded-2xl border border-slate-200 p-8">
                        <svg class="w-16 h-16 mx-auto mb-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        <h3 class="text-base font-bold text-slate-800">No properties matched your criteria</h3>
                        <p class="text-xs text-slate-500 mt-1">Try resetting some filters or searching a different district.</p>
                        <a href="{{ route('properties.index') }}" class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white text-xs font-bold rounded-xl">View All Listings</a>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($properties as $prop)
                            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs hover:shadow-lg transition overflow-hidden flex flex-col group">
                                <div class="relative aspect-video bg-slate-100 overflow-hidden">
                                    @if($prop->coverImage)
                                        <img src="{{ $prop->coverImage->url }}" alt="{{ $prop->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                    @endif
                                    <div class="absolute top-2 left-2">
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold text-white {{ $prop->listing_type->value === 'for_rent' ? 'bg-indigo-600' : 'bg-emerald-600' }}">
                                            {{ $prop->listing_type->label() }}
                                        </span>
                                    </div>
                                    <div class="absolute bottom-2 right-2 px-2.5 py-1 rounded-lg bg-slate-950/80 text-white font-extrabold text-xs">
                                        {{ $prop->formatted_price }}
                                    </div>
                                </div>
                                <div class="p-5 flex-1 flex flex-col justify-between">
                                    <div>
                                        <div class="text-[11px] text-slate-400 font-semibold mb-1">{{ $prop->location->name ?? 'Mogadishu' }} &bull; {{ $prop->category->name ?? 'General' }}</div>
                                        <a href="{{ route('properties.show', $prop) }}" class="font-bold text-slate-900 text-sm hover:text-blue-600 line-clamp-1">
                                            {{ $prop->title }}
                                        </a>
                                    </div>
                                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                                        <span>{{ $prop->bedrooms ?? '-' }} Beds &bull; {{ $prop->bathrooms ?? '-' }} Baths</span>
                                        <a href="{{ route('properties.show', $prop) }}" class="font-bold text-blue-600">Details &rarr;</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $properties->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-layouts.web>
