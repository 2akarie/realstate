<x-layouts.admin>
    <x-slot:title>{{ $employee->user->name }}</x-slot:title>
    <x-slot:heading>{{ $employee->user->name }}</x-slot:heading>
    <x-slot:subheading>Employee Profile &bull; {{ $employee->position }}</x-slot:subheading>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Employee Info Card -->
        <div class="space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                <div class="w-16 h-16 rounded-2xl bg-blue-600 text-white font-extrabold text-2xl flex items-center justify-center mb-4 shadow-md">
                    {{ substr($employee->user->name, 0, 1) }}
                </div>
                <h3 class="font-extrabold text-lg text-slate-900">{{ $employee->user->name }}</h3>
                <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 capitalize">
                    {{ $employee->position }}
                </span>

                <div class="mt-6 space-y-3 text-xs border-t border-slate-100 pt-4">
                    <div>
                        <span class="font-bold uppercase text-slate-400 block">Employee Code</span>
                        <span class="text-slate-800 font-mono font-semibold">{{ $employee->employee_code }}</span>
                    </div>
                    <div>
                        <span class="font-bold uppercase text-slate-400 block">Email</span>
                        <span class="text-slate-800 font-semibold">{{ $employee->user->email }}</span>
                    </div>
                    <div>
                        <span class="font-bold uppercase text-slate-400 block">Phone</span>
                        <span class="text-slate-800 font-semibold">{{ $employee->phone }}</span>
                    </div>
                    <div>
                        <span class="font-bold uppercase text-slate-400 block">Role</span>
                        <span class="text-slate-800 font-semibold capitalize">{{ $employee->user->roles->first()?->name ? ucfirst(str_replace('-', ' ', $employee->user->roles->first()->name)) : 'N/A' }}</span>
                    </div>
                    <div>
                        <span class="font-bold uppercase text-slate-400 block">Hire Date</span>
                        <span class="text-slate-800">{{ $employee->hire_date ? \Carbon\Carbon::parse($employee->hire_date)->format('M d, Y') : 'N/A' }}</span>
                    </div>
                    @if($employee->salary)
                        <div>
                            <span class="font-bold uppercase text-slate-400 block">Salary</span>
                            <span class="text-slate-800 font-semibold">${{ number_format($employee->salary, 2) }}/mo</span>
                        </div>
                    @endif
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100 flex gap-2">
                    <a href="{{ route('admin.employees.edit', $employee) }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-md">
                        Edit Profile
                    </a>
                    <a href="{{ route('admin.employees.index') }}" class="px-4 py-2 text-slate-600 text-xs font-semibold hover:bg-slate-50 rounded-xl">
                        Back to List
                    </a>
                </div>
            </div>
        </div>

        <!-- Assigned Properties -->
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
                <h3 class="text-base font-bold text-slate-900 mb-4">Assigned Properties</h3>

                @if($employee->assignedProperties->isEmpty())
                    <p class="text-xs text-slate-400 py-4 text-center">No properties assigned to this employee.</p>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach($employee->assignedProperties as $property)
                            <div class="py-3 flex items-center justify-between">
                                <div>
                                    <a href="{{ route('admin.properties.show', $property) }}" class="font-semibold text-sm text-blue-600 hover:underline">
                                        {{ $property->title }}
                                    </a>
                                    @if($property->location)
                                        <div class="text-xs text-slate-400">{{ $property->location->name }}</div>
                                    @endif
                                </div>
                                <span class="text-xs px-2 py-0.5 rounded-full font-semibold bg-emerald-50 text-emerald-700 capitalize">{{ $property->status->label() }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-layouts.admin>
