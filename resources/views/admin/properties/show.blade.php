<x-layouts.admin>
    <x-slot:title>{{ $property->title }}</x-slot:title>
    <x-slot:heading>{{ $property->title }}</x-slot:heading>
    <x-slot:subheading>Ref #{{ $property->reference_code }} &bull; Listed {{ $property->created_at->format('M d, Y') }}</x-slot:subheading>

    <!-- Top Action Banner -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 mb-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <span class="font-mono text-xs font-bold px-2.5 py-1 rounded-md bg-slate-100 text-slate-800">
                    {{ $property->reference_code }}
                </span>
                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $property->listing_type->value === 'for_rent' ? 'bg-indigo-50 text-indigo-700' : 'bg-emerald-50 text-emerald-700' }}">
                    {{ $property->listing_type->label() }}
                </span>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 capitalize">
                    {{ $property->status->label() }}
                </span>
                @if($property->is_featured)
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 flex items-center gap-1">
                        ★ Featured
                    </span>
                @endif
                @if($property->is_verified)
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 flex items-center gap-1">
                        ✓ Verified
                    </span>
                @endif
            </div>
            <div class="text-3xl font-extrabold text-slate-900 tracking-tight">
                {{ $property->formatted_price }}
            </div>
            <div class="text-xs text-slate-500 mt-1 flex items-center gap-2">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span>{{ $property->address }}, {{ $property->location->name ?? 'Mogadishu' }}</span>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            @if($property->listing_type->value === 'for_rent' && $property->status->value === 'available')
                <a href="{{ route('admin.rentals.create') }}?property_id={{ $property->id }}" 
                   class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                    + Create Lease Agreement
                </a>
            @endif

            @if($property->listing_type->value === 'for_sale' && $property->status->value === 'available')
                <a href="{{ route('admin.sales.create') }}?property_id={{ $property->id }}" 
                   class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                    + Create Sale Contract
                </a>
            @endif

            <a href="{{ route('admin.properties.edit', $property) }}" 
               class="px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl transition">
                Edit Listing
            </a>
        </div>
    </div>

    <!-- Gallery Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8 mb-8">
        <h3 class="text-base font-bold text-slate-900 mb-4">Photos & Gallery ({{ $property->images->count() }})</h3>
        @if($property->images->isEmpty())
            <div class="py-12 border-2 border-dashed border-slate-200 rounded-2xl text-center text-slate-400">
                <svg class="w-12 h-12 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <p class="text-sm">No photos uploaded yet.</p>
                <a href="{{ route('admin.properties.edit', $property) }}" class="inline-block mt-2 text-xs font-semibold text-blue-600 hover:underline">Upload photos in edit mode &rarr;</a>
            </div>
        @else
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                @foreach($property->images as $image)
                    <div class="relative group rounded-xl overflow-hidden border border-slate-200 bg-slate-100 aspect-video">
                        <img src="{{ $image->url }}" alt="{{ $property->title }}" class="w-full h-full object-cover">
                        @if($image->is_cover)
                            <span class="absolute top-2 left-2 bg-blue-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow">Cover</span>
                        @endif
                        <div class="absolute inset-0 bg-slate-900/60 opacity-0 group-hover:opacity-100 flex items-center justify-center gap-2 transition">
                            @if(!$image->is_cover)
                                <form method="POST" action="{{ route('admin.properties.set-cover', [$property, $image]) }}">
                                    @csrf
                                    <button type="submit" class="p-1.5 bg-white text-slate-800 rounded-lg text-xs font-semibold hover:bg-blue-50" title="Set as cover">★</button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('admin.properties.delete-image', $image) }}" onsubmit="return confirm('Delete this photo?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 bg-rose-600 text-white rounded-lg text-xs font-semibold hover:bg-rose-700" title="Delete">✕</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- 2 Column Details -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left: Specifications & Description -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Specs Pill Grid -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
                <h3 class="text-base font-bold text-slate-900 mb-6">Key Specifications</h3>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <div class="text-xs font-bold text-slate-400 uppercase">Category</div>
                        <div class="text-base font-bold text-slate-900 mt-1">{{ $property->category->name ?? 'General' }}</div>
                    </div>

                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <div class="text-xs font-bold text-slate-400 uppercase">Total Area</div>
                        <div class="text-base font-bold text-slate-900 mt-1">{{ $property->area_sqm ? number_format($property->area_sqm) . ' m²' : 'N/A' }}</div>
                    </div>

                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <div class="text-xs font-bold text-slate-400 uppercase">Bedrooms</div>
                        <div class="text-base font-bold text-slate-900 mt-1">{{ $property->bedrooms ?? 'N/A' }}</div>
                    </div>

                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <div class="text-xs font-bold text-slate-400 uppercase">Bathrooms</div>
                        <div class="text-base font-bold text-slate-900 mt-1">{{ $property->bathrooms ?? 'N/A' }}</div>
                    </div>

                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <div class="text-xs font-bold text-slate-400 uppercase">Floors</div>
                        <div class="text-base font-bold text-slate-900 mt-1">{{ $property->floors ?? 1 }}</div>
                    </div>

                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <div class="text-xs font-bold text-slate-400 uppercase">Year Built</div>
                        <div class="text-base font-bold text-slate-900 mt-1">{{ $property->year_built ?? 'N/A' }}</div>
                    </div>

                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <div class="text-xs font-bold text-slate-400 uppercase">Listing Type</div>
                        <div class="text-base font-bold text-slate-900 mt-1">{{ $property->listing_type->label() }}</div>
                    </div>

                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <div class="text-xs font-bold text-slate-400 uppercase">Status</div>
                        <div class="text-base font-bold text-slate-900 mt-1 capitalize">{{ $property->status->label() }}</div>
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
                <h3 class="text-base font-bold text-slate-900 mb-4">About this Property</h3>
                <div class="prose max-w-none text-slate-700 text-sm leading-relaxed whitespace-pre-line">
                    {{ $property->description }}
                </div>
            </div>

            <!-- Amenities -->
            @if($property->features->isNotEmpty())
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
                    <h3 class="text-base font-bold text-slate-900 mb-4">Amenities & Features</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        @foreach($property->features as $feat)
                            <div class="flex items-center gap-2 p-3 rounded-xl bg-slate-50 border border-slate-100">
                                <span class="text-emerald-600 font-bold">✓</span>
                                <span class="text-xs font-semibold text-slate-800">{{ $feat->name }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Right: Owner & Agent Cards -->
        <div class="space-y-8">
            <!-- Owner Info -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                <h3 class="text-base font-bold text-slate-900 mb-4">Property Owner</h3>
                @if($property->owner)
                    <div class="space-y-3">
                        <div>
                            <div class="font-bold text-slate-900">{{ $property->owner->full_name }}</div>
                            <div class="text-xs text-slate-500">{{ $property->owner->phone }}</div>
                            @if($property->owner->email)
                                <div class="text-xs text-slate-500">{{ $property->owner->email }}</div>
                            @endif
                        </div>
                        <a href="{{ route('admin.owners.show', $property->owner) }}" class="inline-block text-xs font-semibold text-blue-600 hover:underline">
                            View Owner Portfolio &rarr;
                        </a>
                    </div>
                @else
                    <p class="text-xs text-slate-400">Company-owned property (No third-party landlord).</p>
                @endif
            </div>

            <!-- Agent Assigned -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                <h3 class="text-base font-bold text-slate-900 mb-4">Assigned Agent</h3>
                @if($property->agent)
                    <div class="flex items-center gap-3">
                        <img src="{{ $property->agent->user->avatar_url }}" alt="{{ $property->agent->user->name }}" class="w-12 h-12 rounded-xl object-cover ring-2 ring-blue-500/20">
                        <div>
                            <div class="font-bold text-slate-900">{{ $property->agent->user->name }}</div>
                            <div class="text-xs text-blue-600 font-medium">{{ $property->agent->position }}</div>
                            <div class="text-xs text-slate-500 mt-1">{{ $property->agent->phone ?? $property->agent->user->phone }}</div>
                        </div>
                    </div>
                @else
                    <p class="text-xs text-slate-400">No agent assigned.</p>
                @endif
            </div>
        </div>
    </div>
</x-layouts.admin>
