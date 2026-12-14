<x-layouts.admin>
    <x-slot:title>Property Owners</x-slot:title>
    <x-slot:heading>Property Owner Management</x-slot:heading>
    <x-slot:subheading>Manage landlords and asset owners represented by the company</x-slot:subheading>

    <div class="flex items-center justify-between mb-6">
        <form method="GET" action="{{ route('admin.owners.index') }}" class="flex items-center gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search owners..." class="px-4 py-2 text-sm rounded-xl border border-slate-200">
            <button type="submit" class="px-4 py-2 bg-slate-900 text-white font-bold text-xs rounded-xl">Search</button>
        </form>

        <a href="{{ route('admin.owners.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-md transition">
            + New Property Owner
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        @if($owners->isEmpty())
            <div class="py-16 text-center text-slate-400">
                <p class="text-sm">No property owners registered yet.</p>
                <a href="{{ route('admin.owners.create') }}" class="inline-block mt-3 px-4 py-2 bg-blue-600 text-white text-xs font-semibold rounded-lg">Add First Owner</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold uppercase text-slate-500">
                            <th class="py-4 px-6">Owner Name</th>
                            <th class="py-4 px-4">Contact</th>
                            <th class="py-4 px-4">Location</th>
                            <th class="py-4 px-4 text-center">Managed Properties</th>
                            <th class="py-4 px-6 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($owners as $o)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-4 px-6 font-bold text-slate-900">
                                    <a href="{{ route('admin.owners.show', $o) }}" class="hover:text-blue-600">{{ $o->full_name }}</a>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="font-medium text-slate-800">{{ $o->phone }}</div>
                                    <div class="text-xs text-slate-400">{{ $o->email ?? '—' }}</div>
                                </td>
                                <td class="py-4 px-4 text-xs text-slate-600">
                                    {{ $o->location->name ?? 'Mogadishu' }}
                                </td>
                                <td class="py-4 px-4 text-center">
                                    <span class="font-bold text-blue-600">{{ $o->properties->count() }}</span>
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <a href="{{ route('admin.owners.show', $o) }}" class="text-xs font-bold text-blue-600 hover:underline">
                                        View Portfolio &rarr;
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-200">
                {{ $owners->links() }}
            </div>
        @endif
    </div>
</x-layouts.admin>
