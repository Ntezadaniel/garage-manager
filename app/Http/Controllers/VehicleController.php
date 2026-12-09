<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function create(Request $request): View
    {
        $customerId = $request->query('customer');
        $customer = $customerId ? Customer::findOrFail($customerId) : null;
        $customers = Customer::orderBy('name')->get();

        return view('vehicles.create', compact('customer', 'customers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'plate' => ['required', 'string', 'max:20'],
            'make' => ['required', 'string', 'max:50'],
            'model' => ['required', 'string', 'max:50'],
            'year' => ['required', 'integer', 'min:1900', 'max:'.(date('Y') + 1)],
            'engine' => ['nullable', 'string', 'max:50'],
            'mileage' => ['nullable', 'integer', 'min:0'],
        ]);

        $vehicle = Vehicle::create($data);

        return redirect()->route('customers.show', $vehicle->customer)
            ->with('status', 'Vehicle added successfully.');
    }
}
