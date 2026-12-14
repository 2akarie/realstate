<x-layouts.admin>
    <x-slot:title>Locations & Districts</x-slot:title>
    <x-slot:heading>Geographic Hierarchy & Locations</x-slot:heading>
    <x-slot:subheading>Manage countries, regions, cities, and districts for property mapping</x-slot:subheading>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Add Location Form -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
            <h3 class="text-base font-bold text-slate-900 mb-4">Add New Location</h3>
            <form method="POST" action="{{ route('admin.locations.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Type <span class="text-rose-500">*</span></label>
                    <select name="type" required class="w-full px-3 py-2 text-sm rounded-xl border border-slate-200">
                        <option value="district">District / Neighborhood</option>
                        <option value="city">City / Municipality</option>
                        <option value="region">Region / State</option>
                        <option value="country">Country</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Parent Location</label>
                    <select name="parent_id" class="w-full px-3 py-2 text-sm rounded-xl border border-slate-200">
                        <option value="">No Parent (Top Level)</option>
                        @foreach($parents as $p)
                            <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->type }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Name (English) <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" required placeholder="e.g. Hodan" class="w-full px-3 py-2 text-sm rounded-xl border border-slate-200">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Name (Somali)</label>
                    <input type="text" name="name_so" placeholder="e.g. Degmada Hodan" class="w-full px-3 py-2 text-sm rounded-xl border border-slate-200">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Latitude</label>
                        <input type="number" step="any" name="latitude" placeholder="2.0386" class="w-full px-3 py-2 text-sm rounded-xl border border-slate-200">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Longitude</label>
                        <input type="number" step="any" name="longitude" placeholder="45.3166" class="w-full px-3 py-2 text-sm rounded-xl border border-slate-200">
                    </div>
                </div>

                <button type="submit" class="w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm rounded-xl shadow-md transition">
                    Save Location
                </button>
            </form>
        </div>

        <!-- Locations List Table -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-base font-bold text-slate-900">Configured Locations</h3>
                <span class="text-xs text-slate-400 font-semibold">{{ $locations->total() }} total</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold uppercase text-slate-500">
                            <th class="py-3 px-4">Name</th>
                            <th class="py-3 px-4">Type</th>
                            <th class="py-3 px-4">Parent Region/City</th>
                            <th class="py-3 px-4 text-center">Listings</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($locations as $loc)
                            <tr class="hover:bg-slate-50">
                                <td class="py-3 px-4 font-semibold text-slate-900">
                                    {{ $loc->name }}
                                    @if($loc->name_so) <span class="text-xs text-slate-400 block font-normal">{{ $loc->name_so }}</span> @endif
                                </td>
                                <td class="py-3 px-4">
                                    <span class="text-xs px-2 py-0.5 rounded font-semibold bg-slate-100 text-slate-700 uppercase">
                                        {{ $loc->type }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-xs text-slate-500">
                                    {{ $loc->parent->name ?? '—' }}
                                </td>
                                <td class="py-3 px-4 text-center font-bold text-blue-600">
                                    {{ $loc->properties->count() }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-200">
                {{ $locations->links() }}
            </div>
        </div>
    </div>
</x-layouts.admin>
