<x-layouts.admin>
    <x-slot:title>Categories & Amenities</x-slot:title>
    <x-slot:heading>Property Categories & Amenities</x-slot:heading>
    <x-slot:subheading>Manage property taxonomy and feature checklists</x-slot:subheading>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Categories Section -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
            <h3 class="text-base font-bold text-slate-900 mb-6 flex items-center justify-between">
                <span>Property Categories</span>
                <span class="text-xs text-slate-400 font-normal">Hierarchical types</span>
            </h3>

            <!-- Category Form -->
            <form method="POST" action="{{ route('admin.categories.store') }}" class="mb-6 p-4 rounded-xl bg-slate-50 border border-slate-100 space-y-3">
                @csrf
                <div class="text-xs font-bold uppercase text-slate-500">Add New Category</div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <input type="text" name="name" required placeholder="Name (e.g. Penthouse)" class="px-3 py-2 text-sm rounded-lg border border-slate-200">
                    <select name="parent_id" class="px-3 py-2 text-sm rounded-lg border border-slate-200">
                        <option value="">Top-Level Category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <input type="text" name="name_so" placeholder="Somali Name (optional)" class="px-3 py-2 text-sm rounded-lg border border-slate-200">
                    <button type="submit" class="py-2 px-4 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-lg transition">
                        + Add Category
                    </button>
                </div>
            </form>

            <!-- Categories Tree -->
            <div class="space-y-4">
                @foreach($categories as $parent)
                    <div class="border border-slate-200 rounded-xl p-4">
                        <div class="flex items-center justify-between font-bold text-slate-900 text-sm">
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                                <span>{{ $parent->name }}</span>
                                @if($parent->name_so) <span class="text-xs text-slate-400 font-normal">({{ $parent->name_so }})</span> @endif
                            </div>
                            <span class="text-xs text-slate-400 font-semibold">{{ $parent->children->count() }} sub-types</span>
                        </div>

                        @if($parent->children->isNotEmpty())
                            <div class="mt-3 pl-4 border-l-2 border-slate-100 space-y-1.5">
                                @foreach($parent->children as $child)
                                    <div class="text-xs text-slate-600 flex items-center justify-between py-1">
                                        <span>&bull; {{ $child->name }}</span>
                                        @if($child->name_so) <span class="text-slate-400">{{ $child->name_so }}</span> @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Amenities / Features Section -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
            <h3 class="text-base font-bold text-slate-900 mb-6 flex items-center justify-between">
                <span>Features & Amenities</span>
                <span class="text-xs text-slate-400 font-normal">{{ $features->count() }} features</span>
            </h3>

            <!-- Add Feature Form -->
            <form method="POST" action="{{ route('admin.features.store') }}" class="mb-6 p-4 rounded-xl bg-slate-50 border border-slate-100 space-y-3">
                @csrf
                <div class="text-xs font-bold uppercase text-slate-500">Add New Feature</div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <input type="text" name="name" required placeholder="Name (e.g. Solar Power)" class="px-3 py-2 text-sm rounded-lg border border-slate-200">
                    <input type="text" name="name_so" placeholder="Somali Name (e.g. Qorraxda)" class="px-3 py-2 text-sm rounded-lg border border-slate-200">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <select name="field_type" class="px-3 py-2 text-sm rounded-lg border border-slate-200">
                        <option value="boolean">Yes/No Checkbox</option>
                        <option value="number">Numeric (e.g. count)</option>
                        <option value="text">Text value</option>
                    </select>
                    <button type="submit" class="py-2 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-lg transition">
                        + Add Feature
                    </button>
                </div>
            </form>

            <div class="divide-y divide-slate-100">
                @foreach($features as $feat)
                    <div class="py-3 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-600 text-xs font-bold flex items-center justify-center">✓</span>
                            <div>
                                <div class="text-sm font-semibold text-slate-900">{{ $feat->name }}</div>
                                @if($feat->name_so) <div class="text-xs text-slate-400">{{ $feat->name_so }}</div> @endif
                            </div>
                        </div>
                        <span class="text-xs px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 font-medium">
                            {{ $feat->properties_count }} listings
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-layouts.admin>
