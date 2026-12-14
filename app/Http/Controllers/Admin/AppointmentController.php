<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Employee;
use App\Models\Property;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Appointment::with(['property.location', 'customer', 'employee.user', 'agent.user'])
            ->latest('scheduled_at');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('customer_name', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_phone', 'like', '%' . $request->search . '%')
                  ->orWhereHas('customer', function ($cq) use ($request) {
                      $cq->where('full_name', 'like', '%' . $request->search . '%')
                         ->orWhere('phone', 'like', '%' . $request->search . '%');
                  });
            });
        }

        $appointments = $query->paginate(20)->withQueryString();

        return view('admin.appointments.index', compact('appointments'));
    }

    public function create()
    {
        $properties = Property::where('status', 'available')->orderBy('title')->get();
        $agents     = Employee::with('user')->get()->sortBy('full_name');

        return view('admin.appointments.create', compact('properties', 'agents'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'property_id'      => 'required|exists:properties,id',
            'customer_name'    => 'required|string|max:255',
            'customer_phone'   => 'required|string|max:50',
            'customer_email'   => 'nullable|email|max:255',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required|string',
            'employee_id'      => 'nullable|exists:employees,id',
            'notes'            => 'nullable|string|max:1000',
        ]);

        // Combine date + time into scheduled_at
        $scheduledAt = $validated['appointment_date'] . ' ' . $validated['appointment_time'] . ':00';

        Appointment::create([
            'property_id'    => $validated['property_id'],
            'customer_name'  => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'customer_email' => $validated['customer_email'] ?? null,
            'employee_id'    => $validated['employee_id'] ?? null,
            'scheduled_at'   => $scheduledAt,
            'notes'          => $validated['notes'] ?? null,
            'status'         => 'pending',
        ]);

        return redirect()->route('admin.appointments.index')
            ->with('success', 'Appointment scheduled successfully for ' . $validated['customer_name'] . '.');
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        $request->validate(['status' => 'required|in:pending,confirmed,completed,cancelled']);
        $appointment->update(['status' => $request->status]);

        return back()->with('success', 'Appointment status updated to ' . ucfirst($request->status) . '.');
    }
}
