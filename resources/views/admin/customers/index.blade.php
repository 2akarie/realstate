<x-layouts.admin>
    <x-slot:title>Customers (CRM)</x-slot:title>
    <x-slot:heading>Customer Management</x-slot:heading>
    <x-slot:subheading>Manage tenants, buyers, and prospective clients</x-slot:subheading>

    <div class="flex items-center justify-between mb-6">
        <form method="GET" action="{{ route('admin.customers.index') }}" class="flex items-center gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, phone, email..." class="px-4 py-2 text-sm rounded-xl border border-slate-200">
            <select name="type" class="px-3 py-2 text-sm rounded-xl border border-slate-200">
                <option value="">All Types</option>
                <option value="tenant" {{ request('type') === 'tenant' ? 'selected' : '' }}>Tenants</option>
                <option value="buyer" {{ request('type') === 'buyer' ? 'selected' : '' }}>Buyers</option>
                <option value="prospect" {{ request('type') === 'prospect' ? 'selected' : '' }}>Prospects</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-slate-900 text-white font-bold text-xs rounded-xl">Search</button>
        </form>

        <a href="{{ route('admin.customers.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-md transition">
            + New Customer
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        @if($customers->isEmpty())
            <div class="py-16 text-center text-slate-400">
                <p class="text-sm">No customers registered yet.</p>
                <a href="{{ route('admin.customers.create') }}" class="inline-block mt-3 px-4 py-2 bg-blue-600 text-white text-xs font-semibold rounded-lg">Add First Customer</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold uppercase text-slate-500">
                            <th class="py-4 px-6">Customer Name</th>
                            <th class="py-4 px-4">Contact</th>
                            <th class="py-4 px-4">Type</th>
                            <th class="py-4 px-4">Location</th>
                            <th class="py-4 px-4 text-center">Active Contracts</th>
                            <th class="py-4 px-6 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($customers as $c)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-4 px-6 font-bold text-slate-900">
                                    <a href="{{ route('admin.customers.show', $c) }}" class="hover:text-blue-600">{{ $c->full_name }}</a>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="font-medium text-slate-800">{{ $c->phone }}</div>
                                    <div class="text-xs text-slate-400">{{ $c->email ?? '—' }}</div>
                                </td>
                                <td class="py-4 px-4">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 capitalize">
                                        {{ $c->customer_type }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-xs text-slate-600">
                                    {{ $c->location->name ?? 'Mogadishu' }}
                                </td>
                                <td class="py-4 px-4 text-center">
                                    <span class="font-bold text-blue-600">{{ $c->rentalContracts->count() + $c->saleContracts->count() }}</span>
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <a href="{{ route('admin.customers.show', $c) }}" class="text-xs font-bold text-blue-600 hover:underline">
                                        Profile &rarr;
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-200">
                {{ $customers->links() }}
            </div>
        @endif
    </div>
</x-layouts.admin>
