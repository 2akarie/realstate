<x-layouts.admin>
    <x-slot:title>Rental Agreements</x-slot:title>
    <x-slot:heading>Rental Management</x-slot:heading>
    <x-slot:subheading>Manage tenant leases, monthly rents, and renewals</x-slot:subheading>

    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.rentals.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-bold {{ !request('status') ? 'bg-slate-900 text-white' : 'bg-white text-slate-700 border' }}">All Leases</a>
            <a href="{{ route('admin.rentals.index') }}?status=active" class="px-3 py-1.5 rounded-lg text-xs font-bold {{ request('status') === 'active' ? 'bg-slate-900 text-white' : 'bg-white text-slate-700 border' }}">Active</a>
            <a href="{{ route('admin.rentals.index') }}?status=expired" class="px-3 py-1.5 rounded-lg text-xs font-bold {{ request('status') === 'expired' ? 'bg-slate-900 text-white' : 'bg-white text-slate-700 border' }}">Expired</a>
        </div>
        <a href="{{ route('admin.rentals.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-md transition">
            + New Rental Agreement
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        @if($contracts->isEmpty())
            <div class="py-16 text-center text-slate-400">
                <p class="text-sm">No rental contracts registered yet.</p>
                <a href="{{ route('admin.rentals.create') }}" class="inline-block mt-3 px-4 py-2 bg-blue-600 text-white text-xs font-semibold rounded-lg">Create First Lease</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold uppercase text-slate-500">
                            <th class="py-4 px-6">Agreement #</th>
                            <th class="py-4 px-4">Property</th>
                            <th class="py-4 px-4">Tenant</th>
                            <th class="py-4 px-4">Duration</th>
                            <th class="py-4 px-4">Monthly Rent</th>
                            <th class="py-4 px-4">Deposit</th>
                            <th class="py-4 px-4">Status</th>
                            <th class="py-4 px-6 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($contracts as $c)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-4 px-6 font-mono font-bold text-blue-600">
                                    <a href="{{ route('admin.rentals.show', $c) }}">{{ $c->contract_number }}</a>
                                </td>
                                <td class="py-4 px-4">
                                    <a href="{{ route('admin.properties.show', $c->property) }}" class="font-bold text-slate-900 hover:text-blue-600 block">
                                        {{ $c->property->title }}
                                    </a>
                                    <span class="text-xs text-slate-400">{{ $c->property->location->name ?? 'Mogadishu' }}</span>
                                </td>
                                <td class="py-4 px-4 font-semibold text-slate-800">
                                    {{ $c->customer->full_name }}
                                    <span class="text-xs text-slate-400 block font-normal">{{ $c->customer->phone }}</span>
                                </td>
                                <td class="py-4 px-4 text-xs text-slate-600">
                                    {{ $c->start_date->format('M Y') }} &rarr; {{ $c->end_date->format('M Y') }}
                                </td>
                                <td class="py-4 px-4 font-bold text-slate-900">
                                    ${{ number_format($c->monthly_rent, 2) }}
                                </td>
                                <td class="py-4 px-4 text-xs">
                                    ${{ number_format($c->deposit_amount, 2) }}
                                    <span class="block text-[11px] {{ $c->deposit_paid ? 'text-emerald-600 font-semibold' : 'text-amber-600' }}">
                                        {{ $c->deposit_paid ? '✓ Paid' : 'Pending' }}
                                    </span>
                                </td>
                                <td class="py-4 px-4">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 capitalize">
                                        {{ $c->status->label() }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <a href="{{ route('admin.rentals.show', $c) }}" class="text-xs font-bold text-blue-600 hover:underline">
                                        View Details &rarr;
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-200">
                {{ $contracts->links() }}
            </div>
        @endif
    </div>
</x-layouts.admin>
