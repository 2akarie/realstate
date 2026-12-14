<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Property;
use App\Models\RentalContract;
use App\Models\SaleContract;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $year = $request->get('year', date('Y'));

        // Monthly revenue for the chosen year
        $monthlyRevenue = Payment::selectRaw('MONTH(payment_date) as month, SUM(amount) as total')
            ->whereYear('payment_date', $year)
            ->groupBy('month')
            ->pluck('total', 'month')
            ->toArray();

        // Income by payment method
        $methodStats = Payment::selectRaw('payment_method, SUM(amount) as total, COUNT(*) as count')
            ->groupBy('payment_method')
            ->get();

        // High-level sums
        $totalCollected = Payment::sum('amount');
        $activeRentalsValue = RentalContract::where('status', 'active')->sum('monthly_rent');
        $activeSalesValue   = SaleContract::where('status', 'active')->sum('sale_price');

        return view('admin.reports.index', compact(
            'year',
            'monthlyRevenue',
            'methodStats',
            'totalCollected',
            'activeRentalsValue',
            'activeSalesValue'
        ));
    }
}
