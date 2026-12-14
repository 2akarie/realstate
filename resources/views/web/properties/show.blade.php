<x-layouts.web>
    <x-slot:title>{{ $property->title }}</x-slot:title>

    <div class="max-w-7xl mx-auto px-4 sm:px-8 py-8">
        <!-- Breadcrumbs -->
        <nav class="flex items-center gap-2 text-xs text-slate-500 mb-6">
            <a href="{{ route('home') }}" class="hover:text-blue-600">Home</a>
            <span>/</span>
            <a href="{{ route('properties.index') }}" class="hover:text-blue-600">Properties</a>
            <span>/</span>
            <span class="text-slate-800 font-semibold truncate max-w-sm">{{ $property->title }}</span>
        </nav>

        <!-- Header Info -->
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6 mb-8">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="font-mono text-xs font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-800">{{ $property->reference_code }}</span>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold text-white {{ $property->listing_type->value === 'for_rent' ? 'bg-indigo-600' : 'bg-emerald-600' }}">
                        {{ $property->listing_type->label() }}
                    </span>
                    @if($property->is_verified)
                        <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 flex items-center gap-1">
                            ✓ Verified Listing
                        </span>
                    @endif
                </div>
                <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">{{ $property->title }}</h1>
                <div class="text-sm text-slate-500 mt-1 flex items-center gap-2">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>{{ $property->address }}, {{ $property->location->name ?? 'Mogadishu' }}</span>
                </div>
            </div>

            <div class="text-left md:text-right">
                <div class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ $property->formatted_price }}</div>
                <span class="text-xs text-slate-400">Reference #{{ $property->reference_code }}</span>
            </div>
        </div>

        <!-- Photo Showcase -->
        <div class="mb-12" x-data="{ activeImage: '{{ $property->coverImage ? $property->coverImage->url : ($property->images->first()?->url ?? '') }}' }">
            <!-- Main Hero Image -->
            <div class="rounded-3xl overflow-hidden bg-slate-100 aspect-video md:aspect-[21/9] border border-slate-200 shadow-md mb-4 relative">
                <template x-if="activeImage">
                    <img :src="activeImage" alt="{{ $property->title }}" class="w-full h-full object-cover">
                </template>
                <template x-if="!activeImage">
                    <div class="w-full h-full flex items-center justify-center text-slate-300">
                        <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                </template>
            </div>

            <!-- Thumbnail Carousel -->
            @if($property->images->count() > 1)
                <div class="flex items-center gap-3 overflow-x-auto pb-2">
                    @foreach($property->images as $img)
                        <button type="button" @click="activeImage = '{{ $img->url }}'" 
                                class="w-24 h-16 rounded-xl overflow-hidden border-2 transition shrink-0"
                                :class="activeImage === '{{ $img->url }}' ? 'border-blue-600 ring-2 ring-blue-500/30' : 'border-slate-200 opacity-70 hover:opacity-100'">
                            <img src="{{ $img->url }}" class="w-full h-full object-cover">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- 2 Column Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            <!-- Left 2 Columns: Details & Amenities -->
            <div class="lg:col-span-2 space-y-10">
                <!-- Quick Specs Grid -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs">
                    <h3 class="text-base font-bold text-slate-900 mb-6">Property Overview</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-6 text-center">
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                            <div class="text-xs font-semibold text-slate-400 uppercase">Category</div>
                            <div class="font-bold text-slate-900 mt-1 text-sm sm:text-base">{{ $property->category->name ?? 'General' }}</div>
                        </div>
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                            <div class="text-xs font-semibold text-slate-400 uppercase">Bedrooms</div>
                            <div class="font-bold text-slate-900 mt-1 text-sm sm:text-base">{{ $property->bedrooms ?? 'N/A' }}</div>
                        </div>
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                            <div class="text-xs font-semibold text-slate-400 uppercase">Bathrooms</div>
                            <div class="font-bold text-slate-900 mt-1 text-sm sm:text-base">{{ $property->bathrooms ?? 'N/A' }}</div>
                        </div>
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                            <div class="text-xs font-semibold text-slate-400 uppercase">Area</div>
                            <div class="font-bold text-slate-900 mt-1 text-sm sm:text-base">{{ $property->area_sqm ? number_format($property->area_sqm) . ' m²' : 'N/A' }}</div>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs">
                    <h3 class="text-base font-bold text-slate-900 mb-4">Detailed Description</h3>
                    <div class="prose max-w-none text-slate-600 text-sm leading-relaxed whitespace-pre-line">
                        {{ $property->description }}
                    </div>
                </div>

                <!-- Amenities Checklist -->
                @if($property->features->isNotEmpty())
                    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs">
                        <h3 class="text-base font-bold text-slate-900 mb-6">Features & Amenities</h3>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                            @foreach($property->features as $f)
                                <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 border border-slate-100">
                                    <span class="w-6 h-6 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs font-bold">✓</span>
                                    <span class="text-xs font-bold text-slate-800">{{ $f->name }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Right Column: Direct Contact & Booking Widget -->
            <div class="space-y-6">
                <!-- Direct Contact Actions -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm sticky top-28 space-y-6">
                    <div>
                        <div class="text-xs font-bold uppercase text-slate-400">Listed Price</div>
                        <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $property->formatted_price }}</div>
                    </div>

                    <!-- Direct WhatsApp -->
                    @php
                        $waText = urlencode("Hello, I am interested in property #{$property->reference_code}: '{$property->title}' on your website.");
                    @endphp
                    <a href="https://wa.me/252610000000?text={{ $waText }}" target="_blank" 
                       class="w-full py-3.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm rounded-2xl shadow-lg shadow-emerald-600/20 transition flex items-center justify-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-white animate-pulse"></span>
                        <span>Chat via WhatsApp</span>
                    </a>

                    <a href="tel:+252610000000" 
                       class="w-full py-3 px-4 bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm rounded-2xl transition flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/></svg>
                        <span>Call Agent: +252 61 000 0000</span>
                    </a>

                    <!-- Request a Private Viewing Form -->
                    <div class="pt-6 border-t border-slate-100">
                        <h4 class="text-sm font-bold text-slate-900 mb-1">Book an On-Site Viewing</h4>
                        <p class="text-xs text-slate-400 mb-4">Select your preferred date & time for a private viewing tour.</p>

                        <form method="POST" action="{{ route('properties.book-viewing', $property) }}" class="space-y-3">
                            @csrf
                            <input type="text" name="full_name" required placeholder="Your Full Name" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
                            <input type="text" name="phone" required placeholder="Phone / WhatsApp (+252...)" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
                            <input type="datetime-local" name="scheduled_at" required min="{{ date('Y-m-d\TH:i') }}" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
                            <textarea name="notes" rows="2" placeholder="Any specific questions or preferred time?" class="w-full p-2.5 text-xs rounded-xl border border-slate-200"></textarea>

                            <button type="submit" class="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-md transition">
                                Request Viewing Visit
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Similar Properties -->
        @if($similarProperties->isNotEmpty())
            <div class="mt-20 pt-12 border-t border-slate-200">
                <h3 class="text-2xl font-extrabold text-slate-900 mb-8">Similar Properties You May Like</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($similarProperties as $similar)
                        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-md transition">
                            <div class="aspect-video bg-slate-100 relative">
                                @if($similar->coverImage)
                                    <img src="{{ $similar->coverImage->url }}" class="w-full h-full object-cover">
                                @endif
                                <div class="absolute bottom-2 right-2 px-2 py-1 rounded bg-slate-900/80 text-white text-xs font-bold">
                                    {{ $similar->formatted_price }}
                                </div>
                            </div>
                            <div class="p-4">
                                <a href="{{ route('properties.show', $similar) }}" class="font-bold text-slate-900 text-sm hover:text-blue-600 block truncate">
                                    {{ $similar->title }}
                                </a>
                                <div class="text-xs text-slate-400 mt-1">{{ $similar->location->name ?? 'Mogadishu' }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</x-layouts.web>
