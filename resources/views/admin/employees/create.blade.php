<x-layouts.admin>
    <x-slot:title>Add Employee</x-slot:title>
    <x-slot:heading>Create Staff / Agent Account</x-slot:heading>
    <x-slot:subheading>Grant platform access to an employee</x-slot:subheading>

    <div class="max-w-2xl bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.employees.store') }}" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Full Name <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" required placeholder="Mohamed Abdi" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm font-semibold">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Email (Login) <span class="text-rose-500">*</span></label>
                    <input type="email" name="email" required placeholder="agent@realestate.so" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Phone Number <span class="text-rose-500">*</span></label>
                    <input type="text" name="phone" required placeholder="+252 61 000 1122" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Initial Password <span class="text-rose-500">*</span></label>
                    <input type="password" name="password" required placeholder="Min 8 characters" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Job Position <span class="text-rose-500">*</span></label>
                    <input type="text" name="position" required placeholder="e.g. Senior Property Agent" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">System Role & Permissions <span class="text-rose-500">*</span></label>
                    <select name="role" required class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                        @foreach($roles as $role)
                            <option value="{{ $role->name }}">{{ ucfirst(str_replace('-', ' ', $role->name)) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Hire Date <span class="text-rose-500">*</span></label>
                    <input type="date" name="hire_date" value="{{ date('Y-m-d') }}" required class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Monthly Salary ($)</label>
                    <input type="number" step="0.01" name="salary" placeholder="800" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.employees.index') }}" class="px-5 py-2.5 text-slate-600 text-sm font-semibold">Cancel</a>
                <button type="submit" class="px-7 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm rounded-xl shadow-md">
                    Create Employee
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
