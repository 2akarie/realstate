<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Location;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::with(['location', 'rentalContracts', 'saleContracts'])->latest();

        if ($request->filled('type')) {
            $query->where('customer_type', $request->type);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $customers = $query->paginate(15)->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function create()
    {
        $locations = Location::whereIn('type', ['district', 'city'])->orderBy('name')->get();
        return view('admin.customers.create', compact('locations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name'       => 'required|string|max:150',
            'phone'           => 'required|string|max:20',
            'phone_secondary' => 'nullable|string|max:20',
            'email'           => 'nullable|email|max:150',
            'national_id'     => 'nullable|string|max:50',
            'customer_type'   => 'required|in:tenant,buyer,prospect,both',
            'address'         => 'nullable|string|max:255',
            'location_id'     => 'nullable|exists:locations,id',
            'notes'           => 'nullable|string',
        ]);

        $customer = Customer::create($validated);

        return redirect()->route('admin.customers.show', $customer)
            ->with('success', "Customer '{$customer->full_name}' added successfully.");
    }

    public function show(Customer $customer)
    {
        $customer->load([
            'location',
            'rentalContracts.property',
            'saleContracts.property',
            'appointments.property',
            'documents',
        ]);

        return view('admin.customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        $locations = Location::whereIn('type', ['district', 'city'])->orderBy('name')->get();
        return view('admin.customers.edit', compact('customer', 'locations'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'full_name'       => 'required|string|max:150',
            'phone'           => 'required|string|max:20',
            'phone_secondary' => 'nullable|string|max:20',
            'email'           => 'nullable|email|max:150',
            'national_id'     => 'nullable|string|max:50',
            'customer_type'   => 'required|in:tenant,buyer,prospect,both',
            'address'         => 'nullable|string|max:255',
            'location_id'     => 'nullable|exists:locations,id',
            'notes'           => 'nullable|string',
        ]);
        $customer->update($validated);
        return redirect()->route('admin.customers.show', $customer)->with('success', "Customer updated.");
    }
}
