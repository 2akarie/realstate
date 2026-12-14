<x-layouts.web>
    <!-- Hero Banner with Interactive Search -->
    <section class="relative bg-gradient-to-b from-slate-900 via-slate-900 to-slate-950 text-white py-20 lg:py-28 px-4 sm:px-8 overflow-hidden">
        <!-- Background Ambient Glow -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-7xl h-96 bg-blue-600/20 blur-[120px] rounded-full pointer-events-none"></div>

        <div class="max-w-5xl mx-auto text-center relative z-10">
            <!-- Badge -->
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-blue-500/10 border border-blue-400/20 text-blue-300 text-xs font-semibold mb-6">
                <span class="w-2 h-2 rounded-full bg-blue-400 animate-ping"></span>
                <span>The Most Trusted Real Estate Marketplace in Somalia</span>
            </div>

            <!-- Headline -->
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight">
                Find Your Ideal Property in <span class="bg-gradient-to-r from-blue-400 to-indigo-300 bg-clip-text text-transparent">Somalia</span>
            </h1>
            <p class="mt-4 text-base sm:text-lg text-slate-300 max-w-2xl mx-auto leading-relaxed">
                Discover villas, modern apartments, commercial buildings, and prime land plots in Mogadishu, Hargeisa, Garowe, and beyond.
            </p>

            <!-- Search Card with Purpose Toggle -->
            <div class="mt-10 bg-white rounded-3xl p-4 sm:p-6 shadow-2xl text-slate-900 text-left" x-data="{ purpose: 'for_rent' }">
                <!-- Purpose Tabs -->
                <div class="flex items-center gap-2 mb-4 border-b border-slate-100 pb-3">
                    <button type="button" @click="purpose = 'for_rent'" 
                            :class="purpose === 'for_rent' ? 'bg-blue-600 text-white font-bold' : 'text-slate-600 hover:text-slate-900 font-semibold'" 
                            class="px-5 py-2 rounded-xl text-xs transition">
                        Properties For Rent
                    </button>
                    <button type="button" @click="purpose = 'for_sale'" 
                            :class="purpose === 'for_sale' ? 'bg-blue-600 text-white font-bold' : 'text-slate-600 hover:text-slate-900 font-semibold'" 
                            class="px-5 py-2 rounded-xl text-xs transition">
                        Properties For Sale
                    </button>
                    <button type="button" @click="purpose = 'land'" 
                            :class="purpose === 'land' ? 'bg-blue-600 text-white font-bold' : 'text-slate-600 hover:text-slate-900 font-semibold'" 
                            class="px-5 py-2 rounded-xl text-xs transition">
                        Land & Plots
                    </button>
                </div>

                <!-- Search Form -->
                <form method="GET" action="{{ route('properties.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <input type="hidden" name="purpose" :value="purpose === 'land' ? 'for_sale' : purpose">

                    <!-- District / Location -->
                    <div>
                        <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Location / District</label>
                        <select name="location" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                            <option value="">All Locations (Mogadishu & Regions)</option>
                            @foreach($locations as $loc)
                                <option value="{{ $loc->id }}">{{ $loc->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Property Category -->
                    <div>
                        <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Property Type</label>
                        <select name="category" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                            <option value="">All Categories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Max Price -->
                    <div>
                        <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Max Budget (USD)</label>
                        <input type="number" name="max_price" placeholder="Any Price" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                    </div>

                    <!-- Search Button -->
                    <div class="flex items-end">
                        <button type="submit" class="w-full py-2.5 px-6 bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-sm rounded-xl shadow-lg shadow-blue-600/30 transition flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            <span>Search Properties</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Trust Badges -->
            <div class="mt-12 grid grid-cols-2 sm:grid-cols-4 gap-6 text-slate-400 text-xs font-semibold">
                <div class="flex items-center justify-center gap-2">
                    <span class="text-blue-400 font-bold text-base">✓</span>
                    <span>100% Verified Ownership</span>
                </div>
                <div class="flex items-center justify-center gap-2">
                    <span class="text-blue-400 font-bold text-base">✓</span>
                    <span>Diaspora Client Assistance</span>
                </div>
                <div class="flex items-center justify-center gap-2">
                    <span class="text-blue-400 font-bold text-base">✓</span>
                    <span>Official Rental Leases</span>
                </div>
                <div class="flex items-center justify-center gap-2">
                    <span class="text-blue-400 font-bold text-base">✓</span>
                    <span>Zero Hidden Fees</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Properties Section -->
    @if($featuredProperties->isNotEmpty())
        <section class="max-w-7xl mx-auto px-4 sm:px-8 py-16">
            <div class="flex items-end justify-between mb-8">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-blue-600">Hand-Picked Listings</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Featured Properties</h2>
                </div>
                <a href="{{ route('properties.index') }}" class="text-sm font-bold text-blue-600 hover:text-blue-700 flex items-center gap-1">
                    <span>View All</span>
                    <span>&rarr;</span>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($featuredProperties as $prop)
                    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs hover:shadow-xl transition-all duration-300 overflow-hidden group flex flex-col">
                        <!-- Image Container -->
                        <div class="relative aspect-video bg-slate-100 overflow-hidden">
                            @if($prop->coverImage)
                                <img src="{{ $prop->coverImage->url }}" alt="{{ $prop->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-slate-300">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                            @endif

                            <div class="absolute top-3 left-3 flex items-center gap-2">
                                <span class="px-3 py-1 rounded-full text-xs font-bold text-white shadow-sm {{ $prop->listing_type->value === 'for_rent' ? 'bg-indigo-600' : 'bg-emerald-600' }}">
                                    {{ $prop->listing_type->label() }}
                                </span>
                                @if($prop->is_verified)
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-white/95 text-slate-900 backdrop-blur-sm shadow-sm flex items-center gap-1">
                                        ✓ Verified
                                    </span>
                                @endif
                            </div>

                            <div class="absolute bottom-3 right-3 px-3 py-1.5 rounded-xl bg-slate-950/80 backdrop-blur-sm text-white font-extrabold text-sm shadow">
                                {{ $prop->formatted_price }}
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <div class="text-xs text-slate-400 font-semibold mb-1 flex items-center gap-2">
                                    <span>{{ $prop->category->name ?? 'Property' }}</span>
                                    <span>&bull;</span>
                                    <span>{{ $prop->location->name ?? 'Mogadishu' }}</span>
                                </div>

                                <a href="{{ route('properties.show', $prop) }}" class="font-extrabold text-slate-900 text-lg hover:text-blue-600 transition line-clamp-1">
                                    {{ $prop->title }}
                                </a>

                                <p class="text-xs text-slate-500 mt-2 line-clamp-2 leading-relaxed">
                                    {{ $prop->description }}
                                </p>
                            </div>

                            <!-- Specs & Action -->
                            <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-600">
                                <div class="flex items-center gap-3 font-semibold">
                                    @if($prop->bedrooms) <span>{{ $prop->bedrooms }} Beds</span> @endif
                                    @if($prop->bathrooms) <span>{{ $prop->bathrooms }} Baths</span> @endif
                                    @if($prop->area_sqm) <span>{{ number_format($prop->area_sqm) }} m²</span> @endif
                                </div>

                                <a href="{{ route('properties.show', $prop) }}" class="font-bold text-blue-600 hover:text-blue-700">
                                    Details &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Popular Categories -->
    <section class="bg-white py-16 border-y border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-8">
            <div class="text-center max-w-xl mx-auto mb-12">
                <span class="text-xs font-bold uppercase tracking-wider text-blue-600">Browse by Property Type</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Explore Popular Categories</h2>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                @foreach($categories as $cat)
                    <a href="{{ route('properties.index') }}?category={{ $cat->id }}" 
                       class="p-6 rounded-2xl bg-slate-50 hover:bg-blue-50/50 border border-slate-200/80 hover:border-blue-300 text-center transition group">
                        <div class="w-12 h-12 rounded-xl bg-white shadow-xs mx-auto mb-3 flex items-center justify-center text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                        <div class="font-bold text-sm text-slate-900">{{ $cat->name }}</div>
                        <div class="text-xs text-slate-400 mt-0.5">{{ $cat->properties_count }} listings</div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Latest Properties for Rent -->
    <section class="max-w-7xl mx-auto px-4 sm:px-8 py-16">
        <div class="flex items-end justify-between mb-8">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-indigo-600">Rental Market</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Latest Properties For Rent</h2>
            </div>
            <a href="{{ route('properties.index') }}?purpose=for_rent" class="text-sm font-bold text-blue-600 hover:text-blue-700 flex items-center gap-1">
                <span>View All Rentals</span>
                <span>&rarr;</span>
            </a>
        </div>

        @if($latestRentals->isEmpty())
            <div class="text-center py-12 bg-white rounded-2xl border border-slate-200/80 text-slate-400">
                <p class="text-sm">No rental listings currently available.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($latestRentals as $prop)
                    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs hover:shadow-lg transition overflow-hidden flex flex-col">
                        <div class="relative aspect-video bg-slate-100 overflow-hidden">
                            @if($prop->coverImage)
                                <img src="{{ $prop->coverImage->url }}" alt="{{ $prop->title }}" class="w-full h-full object-cover">
                            @endif
                            <div class="absolute bottom-3 right-3 px-3 py-1.5 rounded-xl bg-slate-950/80 text-white font-extrabold text-sm">
                                {{ $prop->formatted_price }}
                            </div>
                        </div>
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <div class="text-xs text-slate-400 font-semibold mb-1">{{ $prop->location->name ?? 'Mogadishu' }}</div>
                                <a href="{{ route('properties.show', $prop) }}" class="font-bold text-slate-900 text-base hover:text-blue-600 line-clamp-1">
                                    {{ $prop->title }}
                                </a>
                            </div>
                            <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                                <span>{{ $prop->bedrooms ?? '-' }} Beds &bull; {{ $prop->bathrooms ?? '-' }} Baths</span>
                                <a href="{{ route('properties.show', $prop) }}" class="font-bold text-blue-600">Details &rarr;</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <!-- Diaspora Assistance Banner -->
    <section class="max-w-7xl mx-auto px-4 sm:px-8 mb-16">
        <div class="bg-gradient-to-r from-blue-900 via-indigo-900 to-slate-950 rounded-3xl p-8 sm:p-14 text-white shadow-xl flex flex-col lg:flex-row items-center justify-between gap-8">
            <div class="max-w-2xl">
                <span class="text-xs font-bold uppercase tracking-wider text-blue-400">Diaspora & International Buyers</span>
                <h3 class="text-2xl sm:text-3xl font-extrabold mt-2">Living Abroad? We Manage Everything for You</h3>
                <p class="text-sm text-slate-300 mt-2 leading-relaxed">
                    Our team handles virtual video tours, verified title deeds, digital contract signing, and bank/mobile money escrow arrangements. Buy or rent property in Somalia with total peace of mind.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-4">
                <a href="{{ route('contact') }}" class="px-6 py-3 rounded-xl bg-white text-slate-900 font-bold text-sm hover:bg-slate-100 transition shadow">
                    Request Consultation
                </a>
                <a href="https://wa.me/252610000000" target="_blank" class="px-6 py-3 rounded-xl bg-emerald-600 text-white font-bold text-sm hover:bg-emerald-500 transition shadow">
                    WhatsApp Agent Now
                </a>
            </div>
        </div>
    </section>
</x-layouts.web>
