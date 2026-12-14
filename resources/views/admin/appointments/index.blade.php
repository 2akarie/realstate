<x-layouts.admin>
    <x-slot:title>Viewing Appointments</x-slot:title>
    <x-slot:heading>Viewing Appointments</x-slot:heading>
    <x-slot:subheading>Manage property visits and customer appointments</x-slot:subheading>

    <!-- Toolbar -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
        <!-- Search -->
        <form method="GET" class="flex items-center gap-3">
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Search customer name or phone..."
                class="px-4 py-2.5 border border-slate-200 rounded-xl text-sm w-72 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            <select name="status" onchange="this.form.submit()"
                class="px-4 py-2.5 border border-slate-200 rounded-xl text-sm">
                <option value="">All Statuses</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
            <button type="submit" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-sm font-medium transition">
                Search
            </button>
        </form>

        <a href="{{ route('admin.appointments.create') }}"
            class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-semibold transition shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Schedule Appointment
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        @if($appointments->isEmpty())
            <div class="py-16 text-center">
                <svg class="w-16 h-16 mx-auto text-slate-200 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <p class="text-slate-400 text-sm mb-4">No appointments scheduled yet.</p>
                <a href="{{ route('admin.appointments.create') }}"
                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-semibold transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Schedule First Appointment
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold uppercase text-slate-500">
                            <th class="py-4 px-6">Date & Time</th>
                            <th class="py-4 px-4">Property</th>
                            <th class="py-4 px-4">Customer</th>
                            <th class="py-4 px-4">Assigned Agent</th>
                            <th class="py-4 px-4">Status</th>
                            <th class="py-4 px-6 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($appointments as $app)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-4 px-6">
                                    <div class="font-bold text-slate-900">{{ $app->scheduled_at->format('M d, Y') }}</div>
                                    <div class="text-xs text-blue-600 font-semibold">{{ $app->scheduled_at->format('h:i A') }}</div>
                                    @if($app->scheduled_at->isPast())
                                        <span class="text-xs text-rose-500">Past</span>
                                    @elseif($app->scheduled_at->isToday())
                                        <span class="text-xs text-emerald-600 font-bold">Today</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4">
                                    <a href="{{ route('admin.properties.show', $app->property) }}" class="font-bold text-slate-900 hover:text-blue-600 block">
                                        {{ $app->property->title }}
                                    </a>
                                    <span class="text-xs text-slate-400">{{ $app->property->location->name ?? 'Mogadishu' }}</span>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="font-semibold text-slate-800">{{ $app->contact_name }}</div>
                                    <span class="text-xs text-slate-400 block font-normal">{{ $app->contact_phone ?? '—' }}</span>
                                    @if($app->customer_email)
                                        <span class="text-xs text-slate-400 block font-normal">{{ $app->customer_email }}</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-xs text-slate-600">
                                    {{ $app->employee?->full_name ?? $app->agent?->full_name ?? 'Unassigned' }}
                                </td>
                                <td class="py-4 px-4">
                                    @php
                                        $appColors = [
                                            'pending'   => 'bg-amber-50 text-amber-700',
                                            'confirmed' => 'bg-blue-50 text-blue-700',
                                            'completed' => 'bg-emerald-50 text-emerald-700',
                                            'cancelled' => 'bg-rose-50 text-rose-700',
                                        ];
                                    @endphp
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold capitalize {{ $appColors[$app->status] ?? 'bg-slate-100' }}">
                                        {{ $app->status }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <form method="POST" action="{{ route('admin.appointments.status', $app) }}" class="inline-flex items-center gap-1">
                                        @csrf
                                        <select name="status" onchange="this.form.submit()" class="text-xs py-1.5 px-2 rounded-lg border border-slate-200 bg-white cursor-pointer">
                                            <option value="pending" {{ $app->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="confirmed" {{ $app->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                            <option value="completed" {{ $app->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                            <option value="cancelled" {{ $app->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                        </select>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-200">
                {{ $appointments->links() }}
            </div>
        @endif
    </div>
</x-layouts.admin>
