<x-layouts.admin>
    <x-slot:title>Edit Employee</x-slot:title>
    <x-slot:heading>Edit Staff / Agent Account</x-slot:heading>
    <x-slot:subheading>Update details for {{ $employee->user->name }}</x-slot:subheading>

    <div class="max-w-2xl bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.employees.update', $employee) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Full Name <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" required placeholder="Mohamed Abdi" value="{{ old('name', $employee->user->name) }}" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm font-semibold">
                    @error('name') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Email (Login) <span class="text-rose-500">*</span></label>
                    <input type="email" name="email" required placeholder="agent@realestate.so" value="{{ old('email', $employee->user->email) }}" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                    @error('email') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Phone Number <span class="text-rose-500">*</span></label>
                    <input type="text" name="phone" required placeholder="+252 61 000 1122" value="{{ old('phone', $employee->phone) }}" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                    @error('phone') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Job Position <span class="text-rose-500">*</span></label>
                    <input type="text" name="position" required placeholder="e.g. Senior Property Agent" value="{{ old('position', $employee->position) }}" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                    @error('position') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">System Role & Permissions <span class="text-rose-500">*</span></label>
                    <select name="role" required class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                        @foreach($roles as $role)
                            <option value="{{ $role->name }}" @selected(old('role', $employee->user->roles->first()?->name) === $role->name)>{{ ucfirst(str_replace('-', ' ', $role->name)) }}</option>
                        @endforeach
                    </select>
                    @error('role') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Hire Date <span class="text-rose-500">*</span></label>
                    <input type="date" name="hire_date" required value="{{ old('hire_date', $employee->hire_date?->format('Y-m-d') ?? $employee->hire_date) }}" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                    @error('hire_date') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Monthly Salary ($)</label>
                    <input type="number" step="0.01" name="salary" placeholder="800" value="{{ old('salary', $employee->salary) }}" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                    @error('salary') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.employees.index') }}" class="px-5 py-2.5 text-slate-600 text-sm font-semibold">Cancel</a>
                <button type="submit" class="px-7 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm rounded-xl shadow-md">
                    Update Employee
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
