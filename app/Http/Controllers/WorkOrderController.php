<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\WorkOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WorkOrderController extends Controller
{
    public function create(Request $request): View
    {
        $vehicleId = $request->query('vehicle');
        $vehicle = $vehicleId ? Vehicle::with('customer')->findOrFail($vehicleId) : null;

        return view('work-orders.create', compact('vehicle'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'problem' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
            'date_in' => ['required', 'date'],
        ]);

        $workOrder = WorkOrder::create([
            'vehicle_id' => $data['vehicle_id'],
            'created_by' => auth()->id(),
            'status' => 'booked',
            'problem' => $data['problem'],
            'notes' => $data['notes'] ?? null,
            'date_in' => $data['date_in'],
        ]);

        return redirect()->route('work-orders.show', $workOrder)
            ->with('status', 'Work order created successfully.');
    }

    public function show(WorkOrder $workOrder): View
    {
        $workOrder->load(['vehicle.customer', 'items']);

        return view('work-orders.show', compact('workOrder'));
    }
}
