<?php

namespace App\Http\Controllers\Web;

use App\Enums\ListingType;
use App\Enums\PropertyStatus;
use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\Property;
use App\Models\PropertyCategory;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProperties = Property::with(['category', 'location', 'coverImage'])
            ->available()
            ->featured()
            ->latest()
            ->take(6)
            ->get();

        $latestRentals = Property::with(['category', 'location', 'coverImage'])
            ->available()
            ->forRent()
            ->latest()
            ->take(6)
            ->get();

        $latestSales = Property::with(['category', 'location', 'coverImage'])
            ->available()
            ->forSale()
            ->latest()
            ->take(6)
            ->get();

        $categories = PropertyCategory::whereNull('parent_id')
            ->withCount('properties')
            ->orderBy('sort_order')
            ->get();

        $locations = Location::where('type', 'district')
            ->withCount('properties')
            ->having('properties_count', '>', 0)
            ->orderByDesc('properties_count')
            ->take(8)
            ->get();

        if ($locations->isEmpty()) {
            $locations = Location::where('type', 'district')->take(8)->get();
        }

        return view('web.home', compact(
            'featuredProperties',
            'latestRentals',
            'latestSales',
            'categories',
            'locations'
        ));
    }
}
