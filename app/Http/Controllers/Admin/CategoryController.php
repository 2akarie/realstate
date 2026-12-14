<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PropertyCategory;
use App\Models\PropertyFeature;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = PropertyCategory::with('children')->whereNull('parent_id')->orderBy('sort_order')->get();
        $features   = PropertyFeature::withCount('properties')->orderBy('name')->get();

        return view('admin.categories.index', compact('categories', 'features'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:100',
            'name_so'    => 'nullable|string|max:100',
            'name_ar'    => 'nullable|string|max:100',
            'parent_id'  => 'nullable|exists:property_categories,id',
            'icon'       => 'nullable|string|max:50',
            'sort_order' => 'nullable|integer',
        ]);

        PropertyCategory::create([
            'name'       => $request->name,
            'name_so'    => $request->name_so,
            'name_ar'    => $request->name_ar,
            'slug'       => Str::slug($request->name),
            'parent_id'  => $request->parent_id,
            'icon'       => $request->icon ?? 'home',
            'sort_order' => $request->sort_order ?? 0,
            'is_active'  => true,
        ]);

        return back()->with('success', 'Category created successfully.');
    }

    public function storeFeature(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:100',
            'name_so'    => 'nullable|string|max:100',
            'name_ar'    => 'nullable|string|max:100',
            'icon'       => 'nullable|string|max:50',
            'field_type' => 'required|in:boolean,text,number',
        ]);

        PropertyFeature::create($request->only('name', 'name_so', 'name_ar', 'icon', 'field_type'));

        return back()->with('success', 'Feature created successfully.');
    }
}
