<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContractStatus;
use App\Enums\ListingType;
use App\Enums\PropertyStatus;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\Property;
use App\Models\RentalContract;
use App\Models\SaleContract;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_properties'     => Property::count(),
            'for_rent'             => Property::where('listing_type', ListingType::ForRent)->count(),
            'for_sale'             => Property::where('listing_type', ListingType::ForSale)->count(),
            'available'            => Property::where('status', PropertyStatus::Available)->count(),
            'active_rentals'       => RentalContract::where('status', ContractStatus::Active)->count(),
            'active_sales'         => SaleContract::where('status', ContractStatus::Active)->count(),
            'total_customers'      => Customer::count(),
            'total_revenue'        => Payment::sum('amount'),
            'pending_appointments' => Appointment::where('status', 'pending')->count(),
        ];

        $recentProperties = Property::with(['category', 'location', 'coverImage'])
            ->latest()
            ->take(5)
            ->get();

        $recentPayments = Payment::with(['payable', 'recordedBy'])
            ->latest()
            ->take(5)
            ->get();

        $recentAppointments = Appointment::with(['property', 'customer'])
            ->latest('scheduled_at')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentProperties', 'recentPayments', 'recentAppointments'));
    }
}
