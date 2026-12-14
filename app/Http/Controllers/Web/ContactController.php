<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('web.contact');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:150',
            'phone'       => 'required|string|max:20',
            'email'       => 'nullable|email|max:150',
            'property_id' => 'nullable|exists:properties,id',
            'message'     => 'required|string|max:1000',
        ]);

        Inquiry::create($validated);

        return back()->with('success', 'Thank you for reaching out! Our team will contact you shortly.');
    }
}
