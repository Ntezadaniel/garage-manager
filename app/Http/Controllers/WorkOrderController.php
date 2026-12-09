<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Vehicle;
use App\Models\WorkOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WorkOrderController extends Controller
{
    public function index(Request $request): View
    {
        $team = auth()->user()->currentTeam;
        $status = $request->query('status');

        $query = WorkOrder::where('team_id', $team->id)
            ->with(['vehicle.customer', 'items', 'assignedTo'])
            ->latest();

        if ($status) {
            $query->where('status', $status);
        }

        $workOrders = $query->paginate(20)->withQueryString();

        return view('work-orders.index', compact('workOrders', 'status'));
    }

    public function create(Request $request): View
    {
        $vehicleId = $request->query('vehicle');
        $vehicle = $vehicleId ? Vehicle::with('customer')->findOrFail($vehicleId) : null;
        $team = auth()->user()->currentTeam;
        $technicians = $team->members()->wherePivot('role', '!=', 'owner')->get(['users.id', 'users.name']);

        return view('work-orders.create', compact('vehicle', 'technicians'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'problem' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
            'date_in' => ['required', 'date'],
            'assigned_to' => ['nullable', 'exists:users,id'],
        ]);

        $workOrder = WorkOrder::create([
            'team_id' => auth()->user()->currentTeam->id,
            'vehicle_id' => $data['vehicle_id'],
            'created_by' => auth()->id(),
            'assigned_to' => $data['assigned_to'] ?? null,
            'status' => 'booked',
            'problem' => $data['problem'],
            'notes' => $data['notes'] ?? null,
            'date_in' => $data['date_in'],
        ]);

        return redirect()->route('work-orders.show', ['work_order' => $workOrder, 'current_team' => auth()->user()->currentTeam->slug])
            ->with('status', 'Work order created successfully.');
    }

    public function show(Request $request): View
    {
        $user = $request->user();
        $team = $user->currentTeam;
        $work_order = $request->route('work_order');

        $workOrder = WorkOrder::where('team_id', $team->id)
            ->with(['vehicle.customer', 'items', 'assignedTo', 'creator'])
            ->findOrFail($work_order);

        $technicians = $team->members()->wherePivot('role', '!=', 'owner')->get(['users.id', 'users.name']);

        return view('work-orders.show', compact('workOrder', 'technicians'));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $team = $user->currentTeam;
        $work_order = $request->route('work_order');

        $workOrder = WorkOrder::where('team_id', $team->id)->findOrFail($work_order);

        $data = $request->validate([
            'assigned_to' => ['nullable', 'exists:users,id'],
            'status' => ['nullable', 'in:booked,in_progress,completed,invoiced'],
            'notes' => ['nullable', 'string'],
            'problem' => ['nullable', 'string'],
            'date_out' => ['nullable', 'date'],
        ]);

        $workOrder->update($data);

        return redirect()->route('work-orders.show', ['work_order' => $workOrder, 'current_team' => $team->slug])
            ->with('status', 'Work order updated successfully.');
    }
}