<x-layouts.admin>
    <x-slot:title>Staff & Agents</x-slot:title>
    <x-slot:heading>Employee & Agent Management</x-slot:heading>
    <x-slot:subheading>Manage internal real estate agents, accountants, and staff accounts</x-slot:subheading>

    <div class="flex items-center justify-end mb-6">
        <a href="{{ route('admin.employees.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-md transition">
            + New Employee / Agent
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        @if($employees->isEmpty())
            <div class="py-16 text-center text-slate-400">
                <p class="text-sm">No employees registered yet.</p>
                <a href="{{ route('admin.employees.create') }}" class="inline-block mt-3 px-4 py-2 bg-blue-600 text-white text-xs font-semibold rounded-lg">Add First Employee</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold uppercase text-slate-500">
                            <th class="py-4 px-6">Employee</th>
                            <th class="py-4 px-4">Code</th>
                            <th class="py-4 px-4">Role</th>
                            <th class="py-4 px-4">Position</th>
                            <th class="py-4 px-4">Hire Date</th>
                            <th class="py-4 px-4 text-center">Assigned Listings</th>
                            <th class="py-4 px-6 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($employees as $emp)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-4 px-6">
                                    <a href="{{ route('admin.employees.show', $emp) }}" class="flex items-center gap-3 group">
                                        <img src="{{ $emp->user->avatar_url }}" alt="{{ $emp->user->name }}" class="w-9 h-9 rounded-xl object-cover ring-2 ring-blue-500/20">
                                        <div>
                                            <div class="font-bold text-slate-900 group-hover:text-blue-600 transition">{{ $emp->user->name }}</div>
                                            <div class="text-xs text-slate-400">{{ $emp->user->email }}</div>
                                        </div>
                                    </a>
                                </td>
                                <td class="py-4 px-4 font-mono text-xs font-semibold text-slate-600">
                                    {{ $emp->employee_code }}
                                </td>
                                <td class="py-4 px-4">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 capitalize">
                                        {{ $emp->user->roles->first()?->name ?? 'Staff' }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 font-medium text-slate-800">
                                    {{ $emp->position }}
                                </td>
                                <td class="py-4 px-4 text-xs text-slate-500">
                                    {{ $emp->hire_date->format('M d, Y') }}
                                </td>
                                <td class="py-4 px-4 text-center font-bold text-blue-600">
                                    {{ $emp->assignedProperties->count() }}
                                </td>
                                <td class="py-4 px-6 text-right space-x-3">
                                    <a href="{{ route('admin.employees.show', $emp) }}" class="text-xs font-bold text-blue-600 hover:underline">Profile</a>
                                    <a href="{{ route('admin.employees.edit', $emp) }}" class="text-xs font-bold text-slate-600 hover:text-slate-900 hover:underline">Edit</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-200">
                {{ $employees->links() }}
            </div>
        @endif
    </div>
</x-layouts.admin>
