<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PaymentMethod;
use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\RentalContract;
use App\Models\SaleContract;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Enum;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['payable', 'recordedBy'])->latest('payment_date');

        if ($request->filled('method')) {
            $query->where('payment_method', $request->method);
        }

        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('payment_date', [$request->from, $request->to]);
        }

        $payments = $query->paginate(20)->withQueryString();
        $totalCollected = Payment::sum('amount');

        return view('admin.payments.index', compact('payments', 'totalCollected'));
    }

    public function create(Request $request)
    {
        $rentals = RentalContract::where('status', 'active')->with(['customer', 'property'])->get();
        $sales   = SaleContract::where('status', 'active')->with(['customer', 'property'])->get();

        $selectedType = $request->get('type', 'rental');
        $selectedId   = $request->get('id');

        return view('admin.payments.create', compact('rentals', 'sales', 'selectedType', 'selectedId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'payable_type'   => 'required|in:rental,sale',
            'payable_id'     => 'required|integer',
            'amount'         => 'required|numeric|min:0.01',
            'currency'       => 'required|in:USD,SOS',
            'payment_method' => ['required', new Enum(PaymentMethod::class)],
            'payment_date'   => 'required|date',
            'period_from'    => 'nullable|date',
            'period_to'      => 'nullable|date',
            'is_deposit'     => 'nullable|boolean',
            'notes'          => 'nullable|string',
        ]);

        $modelClass = $request->payable_type === 'rental' ? RentalContract::class : SaleContract::class;

        $payment = Payment::create([
            'payable_type'   => $modelClass,
            'payable_id'     => $request->payable_id,
            'amount'         => $request->amount,
            'currency'       => $request->currency,
            'payment_method' => $request->payment_method,
            'payment_date'   => $request->payment_date,
            'period_from'    => $request->period_from,
            'period_to'      => $request->period_to,
            'is_deposit'     => $request->boolean('is_deposit'),
            'notes'          => $request->notes,
            'recorded_by'    => auth()->id(),
        ]);

        return redirect()->route('admin.payments.receipt', $payment)
            ->with('success', "Payment recorded successfully with receipt #{$payment->receipt_number}!");
    }

    public function receipt(Payment $payment)
    {
        $payment->load(['payable.property', 'payable.customer', 'recordedBy']);
        return view('admin.payments.receipt', compact('payment'));
    }
}
