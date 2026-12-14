<x-layouts.admin>
    <x-slot:title>Properties</x-slot:title>
    <x-slot:heading>Property Management</x-slot:heading>
    <x-slot:subheading>Manage all residential, commercial, and land listings</x-slot:subheading>

    <!-- Filter & Search Bar -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm mb-6">
        <form method="GET" action="{{ route('admin.properties.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4">
            <!-- Search -->
            <div class="lg:col-span-2">
                <label class="block text-xs font-semibold text-slate-600 mb-1">Search</label>
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Title, Reference #, Address..." 
                           class="w-full pl-9 pr-4 py-2 text-sm rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
            </div>

            <!-- Purpose -->
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Purpose</label>
                <select name="listing_type" class="w-full py-2 px-3 text-sm rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                    <option value="">All Types</option>
                    <option value="for_rent" {{ request('listing_type') === 'for_rent' ? 'selected' : '' }}>For Rent</option>
                    <option value="for_sale" {{ request('listing_type') === 'for_sale' ? 'selected' : '' }}>For Sale</option>
                </select>
            </div>

            <!-- Status -->
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Status</label>
                <select name="status" class="w-full py-2 px-3 text-sm rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                    <option value="">All Statuses</option>
                    <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Available</option>
                    <option value="rented" {{ request('status') === 'rented' ? 'selected' : '' }}>Rented</option>
                    <option value="sold" {{ request('status') === 'sold' ? 'selected' : '' }}>Sold</option>
                    <option value="under_contract" {{ request('status') === 'under_contract' ? 'selected' : '' }}>Under Contract</option>
                    <option value="maintenance" {{ request('status') === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                </select>
            </div>

            <!-- Location -->
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Location</label>
                <select name="location_id" class="w-full py-2 px-3 text-sm rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                    <option value="">All Locations</option>
                    @foreach($locations as $loc)
                        <option value="{{ $loc->id }}" {{ request('location_id') == $loc->id ? 'selected' : '' }}>{{ $loc->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Action buttons -->
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 py-2 px-4 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold rounded-xl transition">
                    Filter
                </button>
                <a href="{{ route('admin.properties.index') }}" class="py-2 px-3 text-slate-500 hover:bg-slate-100 rounded-xl text-sm transition" title="Clear Filters">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Properties Table / List -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        @if($properties->isEmpty())
            <div class="py-16 text-center">
                <svg class="w-16 h-16 mx-auto mb-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                <h3 class="text-base font-bold text-slate-800">No properties found</h3>
                <p class="text-xs text-slate-500 mt-1">Try adjusting your filters or add a new listing to get started.</p>
                <a href="{{ route('admin.properties.create') }}" class="inline-flex items-center gap-2 mt-4 px-4 py-2 bg-blue-600 text-white font-semibold text-sm rounded-xl">
                    + Add New Property
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/75 border-b border-slate-200 text-xs font-bold uppercase text-slate-500 tracking-wider">
                            <th class="py-4 px-6">Property</th>
                            <th class="py-4 px-4">Type</th>
                            <th class="py-4 px-4">Location</th>
                            <th class="py-4 px-4">Price</th>
                            <th class="py-4 px-4">Status</th>
                            <th class="py-4 px-4">Owner / Agent</th>
                            <th class="py-4 px-6 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @foreach($properties as $property)
                            <tr class="hover:bg-slate-50/60 transition group">
                                <!-- Property Thumbnail & Info -->
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-16 h-14 rounded-xl bg-slate-100 overflow-hidden shrink-0 border border-slate-200 relative">
                                            @if($property->coverImage)
                                                <img src="{{ $property->coverImage->url }}" alt="{{ $property->title }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-slate-300">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                </div>
                                            @endif
                                            @if($property->is_featured)
                                                <span class="absolute top-1 left-1 w-2 h-2 rounded-full bg-amber-400 ring-2 ring-white" title="Featured"></span>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="flex items-center gap-2">
                                                <span class="font-mono text-xs font-semibold px-2 py-0.5 rounded bg-slate-100 text-slate-600">{{ $property->reference_code }}</span>
                                                <span class="text-xs text-slate-400">{{ $property->category->name ?? 'General' }}</span>
                                            </div>
                                            <a href="{{ route('admin.properties.show', $property) }}" class="font-bold text-slate-900 group-hover:text-blue-600 transition block mt-0.5">
                                                {{ $property->title }}
                                            </a>
                                            <div class="text-xs text-slate-500 mt-0.5 flex items-center gap-3">
                                                @if($property->bedrooms) <span>{{ $property->bedrooms }} Beds</span> &bull; @endif
                                                @if($property->bathrooms) <span>{{ $property->bathrooms }} Baths</span> &bull; @endif
                                                @if($property->area_sqm) <span>{{ number_format($property->area_sqm) }} m²</span> @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Purpose / Type -->
                                <td class="py-4 px-4">
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold {{ $property->listing_type->value === 'for_rent' ? 'bg-indigo-50 text-indigo-700' : 'bg-emerald-50 text-emerald-700' }}">
                                        {{ $property->listing_type->label() }}
                                    </span>
                                </td>

                                <!-- Location -->
                                <td class="py-4 px-4">
                                    <div class="font-medium text-slate-800">{{ $property->location->name ?? 'Mogadishu' }}</div>
                                    <div class="text-xs text-slate-400 truncate max-w-[140px]">{{ $property->address }}</div>
                                </td>

                                <!-- Price -->
                                <td class="py-4 px-4 font-extrabold text-slate-900">
                                    {{ $property->formatted_price }}
                                </td>

                                <!-- Status -->
                                <td class="py-4 px-4">
                                    @php
                                        $statusClasses = [
                                            'available'      => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                            'rented'         => 'bg-blue-50 text-blue-700 border-blue-200',
                                            'sold'           => 'bg-slate-100 text-slate-700 border-slate-300',
                                            'under_contract' => 'bg-amber-50 text-amber-700 border-amber-200',
                                            'maintenance'    => 'bg-orange-50 text-orange-700 border-orange-200',
                                            'archived'       => 'bg-rose-50 text-rose-700 border-rose-200',
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold border {{ $statusClasses[$property->status->value] ?? 'bg-slate-100' }}">
                                        <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                        {{ $property->status->label() }}
                                    </span>
                                </td>

                                <!-- Owner / Agent -->
                                <td class="py-4 px-4">
                                    @if($property->owner)
                                        <div class="text-xs font-medium text-slate-800">Owner: {{ $property->owner->full_name }}</div>
                                    @endif
                                    @if($property->agent)
                                        <div class="text-xs text-slate-500">Agent: {{ $property->agent->user->name ?? 'Assigned' }}</div>
                                    @endif
                                    @if(!$property->owner && !$property->agent)
                                        <span class="text-xs text-slate-400">—</span>
                                    @endif
                                </td>

                                <!-- Actions -->
                                <td class="py-4 px-6 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <!-- Featured Star toggle -->
                                        <form method="POST" action="{{ route('admin.properties.toggle-featured', $property) }}">
                                            @csrf
                                            <button type="submit" title="{{ $property->is_featured ? 'Remove featured' : 'Make featured' }}" 
                                                    class="p-2 rounded-lg transition {{ $property->is_featured ? 'text-amber-500 hover:bg-amber-50' : 'text-slate-400 hover:text-amber-500 hover:bg-slate-100' }}">
                                                <svg class="w-4 h-4" fill="{{ $property->is_featured ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                                            </button>
                                        </form>

                                        <!-- View -->
                                        <a href="{{ route('admin.properties.show', $property) }}" class="p-2 text-slate-500 hover:text-blue-600 hover:bg-slate-100 rounded-lg transition" title="View details">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </a>

                                        <!-- Edit -->
                                        <a href="{{ route('admin.properties.edit', $property) }}" class="p-2 text-slate-500 hover:text-emerald-600 hover:bg-slate-100 rounded-lg transition" title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>

                                        <!-- Delete -->
                                        <form method="POST" action="{{ route('admin.properties.destroy', $property) }}" onsubmit="return confirm('Are you sure you want to delete this property?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-slate-100 rounded-lg transition" title="Delete">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-200">
                {{ $properties->links() }}
            </div>
        @endif
    </div>
</x-layouts.admin>
