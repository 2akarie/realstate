<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContractStatus;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Property;
use App\Models\SaleContract;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $query = SaleContract::with(['property', 'customer', 'agent', 'payments'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $contracts = $query->paginate(15)->withQueryString();

        return view('admin.sales.index', compact('contracts'));
    }

    public function create()
    {
        $properties = Property::where('status', 'available')->where('listing_type', 'for_sale')->orderBy('title')->get();
        $customers  = Customer::orderBy('full_name')->get();
        $agents     = Employee::with('user')->get();

        return view('admin.sales.create', compact('properties', 'customers', 'agents'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'property_id'   => 'required|exists:properties,id',
            'customer_id'   => 'required|exists:customers,id',
            'agent_id'      => 'nullable|exists:employees,id',
            'sale_price'    => 'required|numeric|min:0',
            'currency'      => 'required|in:USD,SOS',
            'payment_type'  => 'required|in:full,installment',
            'down_payment'  => 'nullable|numeric|min:0',
            'contract_date' => 'required|date',
            'handover_date' => 'nullable|date',
            'notes'         => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $validated['status'] = ContractStatus::Active;
            $validated['signed_at'] = now();

            $contract = SaleContract::create($validated);

            // Mark property under contract
            Property::where('id', $contract->property_id)->update(['status' => 'under_contract']);

            DB::commit();

            return redirect()->route('admin.sales.show', $contract)
                ->with('success', "Sales Contract #{$contract->contract_number} created successfully!");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(SaleContract $sale)
    {
        $sale->load(['property.coverImage', 'customer', 'agent.user', 'payments.recordedBy', 'installments']);
        return view('admin.sales.show', compact('sale'));
    }
}
