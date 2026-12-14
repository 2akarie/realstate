<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContractStatus;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Property;
use App\Models\RentalContract;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RentalController extends Controller
{
    public function index(Request $request)
    {
        $query = RentalContract::with(['property', 'customer', 'agent', 'payments'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('contract_number', 'like', "%{$search}%")
                  ->orWhereHas('customer', fn($c) => $c->where('full_name', 'like', "%{$search}%"))
                  ->orWhereHas('property', fn($p) => $p->where('title', 'like', "%{$search}%"));
            });
        }

        $contracts = $query->paginate(15)->withQueryString();

        return view('admin.rentals.index', compact('contracts'));
    }

    public function create()
    {
        $properties = Property::where('status', 'available')->where('listing_type', 'for_rent')->orderBy('title')->get();
        $customers  = Customer::orderBy('full_name')->get();
        $agents     = Employee::with('user')->get();

        return view('admin.rentals.create', compact('properties', 'customers', 'agents'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'property_id'     => 'required|exists:properties,id',
            'customer_id'     => 'required|exists:customers,id',
            'agent_id'        => 'nullable|exists:employees,id',
            'start_date'      => 'required|date',
            'end_date'        => 'required|date|after:start_date',
            'monthly_rent'    => 'required|numeric|min:0',
            'currency'        => 'required|in:USD,SOS',
            'deposit_amount'  => 'nullable|numeric|min:0',
            'deposit_paid'    => 'nullable|boolean',
            'payment_due_day' => 'required|integer|min:1|max:28',
            'notes'           => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $validated['deposit_paid'] = $request->boolean('deposit_paid');
            $validated['status'] = ContractStatus::Active;
            $validated['signed_at'] = now();

            $contract = RentalContract::create($validated);

            // Update property status to rented
            Property::where('id', $contract->property_id)->update(['status' => 'rented']);

            DB::commit();

            return redirect()->route('admin.rentals.show', $contract)
                ->with('success', "Rental Contract #{$contract->contract_number} created successfully!");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(RentalContract $rental)
    {
        $rental->load(['property.coverImage', 'customer', 'agent.user', 'payments.recordedBy', 'documents']);
        return view('admin.rentals.show', compact('rental'));
    }

    public function terminate(Request $request, RentalContract $rental)
    {
        $request->validate(['reason' => 'required|string|max:500']);

        DB::beginTransaction();
        try {
            $rental->update([
                'status'             => ContractStatus::Terminated,
                'terminated_at'      => now(),
                'termination_reason' => $request->reason,
            ]);

            // Release property
            $rental->property->update(['status' => 'available']);

            DB::commit();

            return back()->with('success', 'Rental agreement terminated and property marked as available.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
}
