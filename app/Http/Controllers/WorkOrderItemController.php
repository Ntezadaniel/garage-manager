<?php

namespace App\Http\Controllers;

use App\Models\WorkOrder;
use App\Models\WorkOrderItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WorkOrderItemController extends Controller
{
    public function create(Request $request): View
    {
        $team = auth()->user()->currentTeam;
        $work_order = $request->route('work_order');
        $workOrder = WorkOrder::where('team_id', $team->id)
            ->with('items')
            ->findOrFail($work_order);

        return view('work-orders.items.create', compact('workOrder'));
    }

    public function store(Request $request): RedirectResponse
    {
        $team = auth()->user()->currentTeam;
        $work_order = $request->route('work_order');
        $workOrder = WorkOrder::where('team_id', $team->id)->findOrFail($work_order);

        $data = $request->validate([
            'type' => ['required', 'in:service,part'],
            'description' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'numeric', 'min:1'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'unit_cost' => ['required', 'numeric', 'min:0'],
            'time_value' => ['nullable', 'integer', 'min:0'],
            'performed_by' => ['nullable', 'exists:users,id'],
        ]);

        WorkOrderItem::create([
            'work_order_id' => $workOrder->id,
            'type' => $data['type'],
            'description' => $data['description'],
            'quantity' => $data['quantity'],
            'unit_price' => $data['unit_price'],
            'unit_cost' => $data['unit_cost'],
            'time_value' => $data['time_value'] ?? 0,
            'performed_by' => $data['performed_by'] ?? null,
        ]);

        return redirect()->route('work-orders.show', ['work_order' => $workOrder, 'current_team' => $team->slug])
            ->with('status', 'Line item added successfully.');
    }

    public function edit(Request $request): View
    {
        $team = auth()->user()->currentTeam;
        $work_order = $request->route('work_order');
        $item_id = $request->route('item');
        $workOrder = WorkOrder::where('team_id', $team->id)->findOrFail($work_order);
        $item = $workOrder->items()->findOrFail($item_id);
        $technicians = $team->members()->wherePivot('role', '!=', 'owner')->get(['users.id', 'users.name']);

        return view('work-orders.items.edit', compact('workOrder', 'item', 'technicians'));
    }

    public function update(Request $request): RedirectResponse
    {
        $team = auth()->user()->currentTeam;
        $work_order = $request->route('work_order');
        $item_id = $request->route('item');
        $workOrder = WorkOrder::where('team_id', $team->id)->findOrFail($work_order);
        $item = $workOrder->items()->findOrFail($item_id);

        $data = $request->validate([
            'type' => ['required', 'in:service,part'],
            'description' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'numeric', 'min:1'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'unit_cost' => ['required', 'numeric', 'min:0'],
            'time_value' => ['nullable', 'integer', 'min:0'],
            'performed_by' => ['nullable', 'exists:users,id'],
        ]);

        $item->update($data);

        return redirect()->route('work-orders.show', ['work_order' => $workOrder, 'current_team' => $team->slug])
            ->with('status', 'Line item updated successfully.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $team = auth()->user()->currentTeam;
        $work_order = $request->route('work_order');
        $item_id = $request->route('item');
        $workOrder = WorkOrder::where('team_id', $team->id)->findOrFail($work_order);
        $item = $workOrder->items()->findOrFail($item_id);

        $item->delete();

        return redirect()->route('work-orders.show', ['work_order' => $workOrder, 'current_team' => $team->slug])
            ->with('status', 'Line item deleted successfully.');
    }
}