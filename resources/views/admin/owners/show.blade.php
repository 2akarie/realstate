<x-layouts.admin>
    <x-slot:title>{{ $owner->full_name }}</x-slot:title>
    <x-slot:heading>{{ $owner->full_name }}</x-slot:heading>
    <x-slot:subheading>Property Owner Portfolio &bull; {{ $owner->properties->count() }} properties</x-slot:subheading>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Owner Profile Card -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-4">
            <div class="w-16 h-16 rounded-2xl bg-indigo-600 text-white font-extrabold text-2xl flex items-center justify-center shadow-md">
                {{ substr($owner->full_name, 0, 1) }}
            </div>
            <h3 class="font-extrabold text-lg text-slate-900">{{ $owner->full_name }}</h3>
            <div class="text-xs text-slate-500">Phone: {{ $owner->phone }}</div>
            @if($owner->email) <div class="text-xs text-slate-500">Email: {{ $owner->email }}</div> @endif
            @if($owner->national_id) <div class="text-xs text-slate-500 font-mono">ID: {{ $owner->national_id }}</div> @endif
            @if($owner->address) <div class="text-xs text-slate-500">Address: {{ $owner->address }}</div> @endif

            @if($owner->notes)
                <div class="p-3 bg-slate-50 rounded-xl text-xs text-slate-600 border border-slate-100 mt-4">
                    <span class="font-bold block uppercase text-slate-400 text-[10px] mb-1">Payout & Account Info</span>
                    {{ $owner->notes }}
                </div>
            @endif

            <div class="pt-4 border-t border-slate-100 flex items-center gap-2">
                <a href="{{ route('admin.owners.edit', $owner) }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-sm transition">
                    Edit Owner
                </a>
                <a href="{{ route('admin.owners.index') }}" class="px-4 py-2 text-slate-600 hover:bg-slate-50 font-semibold text-xs rounded-xl transition">
                    Back to List
                </a>
            </div>
        </div>

        <!-- Owned Properties -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-base font-bold text-slate-900">Properties Owned ({{ $owner->properties->count() }})</h3>
                <a href="{{ route('admin.properties.create') }}?owner_id={{ $owner->id }}" class="text-xs font-bold text-blue-600 hover:underline">+ Add Property For This Owner</a>
            </div>

            @if($owner->properties->isEmpty())
                <p class="text-xs text-slate-400 py-6 text-center">No properties registered under this owner yet.</p>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach($owner->properties as $prop)
                        <div class="py-4 flex items-center justify-between">
                            <div>
                                <span class="font-mono text-xs font-semibold px-2 py-0.5 rounded bg-slate-100 text-slate-600">{{ $prop->reference_code }}</span>
                                <a href="{{ route('admin.properties.show', $prop) }}" class="font-bold text-slate-900 hover:text-blue-600 block mt-1">
                                    {{ $prop->title }}
                                </a>
                                <div class="text-xs text-slate-400">{{ $prop->category->name ?? 'General' }} &bull; {{ $prop->location->name ?? 'Mogadishu' }}</div>
                            </div>
                            <div class="text-right">
                                <div class="font-bold text-slate-900 text-sm">{{ $prop->formatted_price }}</div>
                                <span class="text-xs px-2 py-0.5 rounded-full font-semibold bg-emerald-50 text-emerald-700 capitalize">{{ $prop->status->label() }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-layouts.admin>
