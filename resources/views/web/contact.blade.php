<x-layouts.web>
    <x-slot:title>Contact Us & Customer Support</x-slot:title>

    <div class="bg-slate-900 text-white py-14 px-4 sm:px-8 border-b border-slate-800">
        <div class="max-w-7xl mx-auto text-center">
            <span class="text-xs font-bold uppercase tracking-wider text-blue-400">Get in Touch</span>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight mt-2">We Are Here to Help</h1>
            <p class="text-sm text-slate-400 mt-2 max-w-xl mx-auto">Have questions about buying, renting, or listing your property in Somalia? Reach out to our specialist team.</p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-8 py-16">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <!-- Contact Info Cards -->
            <div class="space-y-6">
                <!-- Phone -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs flex items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/></svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-slate-900">Call Us Directly</h4>
                        <p class="text-xs text-slate-400 mt-0.5">Mon - Sat: 8:00 AM - 6:00 PM</p>
                        <a href="tel:+252610000000" class="text-sm font-extrabold text-blue-600 block mt-2">+252 61 000 0000</a>
                    </div>
                </div>

                <!-- WhatsApp -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs flex items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 font-bold text-lg">
                        WA
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-slate-900">Direct WhatsApp</h4>
                        <p class="text-xs text-slate-400 mt-0.5">Instant chat with an available agent</p>
                        <a href="https://wa.me/252610000000" target="_blank" class="text-sm font-extrabold text-emerald-600 block mt-2">Chat on WhatsApp &rarr;</a>
                    </div>
                </div>

                <!-- Headquarters -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs flex items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-slate-900">Headquarters Office</h4>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                            Maka Al Mukarama Road, KM4 District<br>
                            Mogadishu, Somalia
                        </p>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="lg:col-span-2 bg-white rounded-3xl p-8 sm:p-12 border border-slate-200/80 shadow-xs">
                <h3 class="text-xl font-bold text-slate-900 mb-2">Send Us an Online Inquiry</h3>
                <p class="text-xs text-slate-500 mb-8">Leave your details and message below. A real estate consultant will follow up with you promptly.</p>

                <form method="POST" action="{{ route('contact.store') }}" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Your Full Name <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" required placeholder="Ahmed Ali" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Phone / WhatsApp Number <span class="text-rose-500">*</span></label>
                            <input type="text" name="phone" required placeholder="+252 61..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Email Address (Optional)</label>
                        <input type="email" name="email" placeholder="you@example.com" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Your Message or Property Requirement <span class="text-rose-500">*</span></label>
                        <textarea name="message" rows="5" required placeholder="Tell us what kind of property you are looking for, budget, location preferences..." class="w-full p-4 rounded-xl border border-slate-200 text-sm"></textarea>
                    </div>

                    <button type="submit" class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm rounded-xl shadow-lg shadow-blue-600/20 transition">
                        Submit Message &rarr;
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-layouts.web>
