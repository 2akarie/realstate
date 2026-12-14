<x-layouts.admin>
    <x-slot:title>Schedule Appointment</x-slot:title>
    <x-slot:heading>Schedule Appointment</x-slot:heading>
    <x-slot:subheading>Book a property viewing appointment for a customer</x-slot:subheading>

    <div class="max-w-3xl">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
            <!-- Header Banner -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-8 py-6">
                <h2 class="text-lg font-bold text-white flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Property Viewing Details
                </h2>
                <p class="text-blue-100 mt-1 text-sm">Fill in the appointment information below</p>
            </div>

            <form action="{{ route('admin.appointments.store') }}" method="POST" class="p-8 space-y-6">
                @csrf

                <!-- Property Selection -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Property <span class="text-red-500">*</span>
                    </label>
                    <select name="property_id" required
                        class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-700 bg-white @error('property_id') border-red-400 @enderror">
                        <option value="">— Select Property —</option>
                        @foreach($properties as $property)
                            <option value="{{ $property->id }}" {{ old('property_id') == $property->id ? 'selected' : '' }}>
                                {{ $property->title }} — {{ $property->reference_code }}
                                ({{ $property->listing_type->label() }})
                            </option>
                        @endforeach
                    </select>
                    @error('property_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Customer Contact -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Customer Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="customer_name" value="{{ old('customer_name') }}" required
                            placeholder="Full name"
                            class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('customer_name') border-red-400 @enderror">
                        @error('customer_name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Customer Phone <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="customer_phone" value="{{ old('customer_phone') }}" required
                            placeholder="+252 61 xxxxxxx"
                            class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('customer_phone') border-red-400 @enderror">
                        @error('customer_phone')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Email (Optional)</label>
                    <input type="email" name="customer_email" value="{{ old('customer_email') }}"
                        placeholder="customer@example.com"
                        class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <!-- Date & Time -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Appointment Date <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="appointment_date" value="{{ old('appointment_date', date('Y-m-d')) }}" required
                            min="{{ date('Y-m-d') }}"
                            class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('appointment_date') border-red-400 @enderror">
                        @error('appointment_date')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Appointment Time <span class="text-red-500">*</span>
                        </label>
                        <select name="appointment_time" required
                            class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('appointment_time') border-red-400 @enderror">
                            <option value="">— Select Time —</option>
                            @foreach(['08:00', '09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00'] as $time)
                                <option value="{{ $time }}" {{ old('appointment_time') == $time ? 'selected' : '' }}>
                                    {{ date('g:i A', strtotime($time)) }}
                                </option>
                            @endforeach
                        </select>
                        @error('appointment_time')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Assigned Agent -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Assign Agent (Optional)</label>
                    <select name="employee_id"
                        class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">— Select Agent —</option>
                        @foreach($agents as $agent)
                            <option value="{{ $agent->id }}" {{ old('employee_id') == $agent->id ? 'selected' : '' }}>
                                {{ $agent->full_name }} — {{ $agent->position ?? 'Agent' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Notes -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Notes / Instructions</label>
                    <textarea name="notes" rows="4" placeholder="Any special instructions or notes..."
                        class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none">{{ old('notes') }}</textarea>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-between pt-6 border-t border-slate-100">
                    <a href="{{ route('admin.appointments.index') }}"
                        class="px-6 py-3 border border-slate-200 rounded-xl text-slate-600 hover:bg-slate-50 font-medium transition text-sm">
                        Cancel
                    </a>
                    <button type="submit"
                        class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition shadow-sm text-sm">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Schedule Appointment
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.admin>
