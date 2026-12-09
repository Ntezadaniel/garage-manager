<x-layouts::app :title="'Work Order #' . $workOrder->id">
    <div class="flex w-full flex-1 flex-col gap-4">
        <div class="flex items-center justify-between">
            <flux:heading size="xl">Work Order #{{ $workOrder->id }}</flux:heading>
            <a href="{{ route('customers.show', $workOrder->vehicle->customer) }}" class="text-sm text-neutral-500 hover:underline">
                ← Back to {{ $workOrder->vehicle->customer->name }}
            </a>
        </div>

        <div class="grid gap-4 md:grid-cols-4">
            <flux:card>
                <div class="text-sm text-neutral-500">Vehicle</div>
                <div class="font-medium">{{ $workOrder->vehicle->year }} {{ $workOrder->vehicle->make }} {{ $workOrder->vehicle->model }}</div>
                <div class="text-sm text-neutral-500 mt-1">{{ $workOrder->vehicle->license_plate }}</div>
            </flux:card>

            <flux:card>
                <div class="text-sm text-neutral-500">Customer</div>
                <div class="font-medium">{{ $workOrder->vehicle->customer->name }}</div>
                <div class="text-sm text-neutral-500 mt-1">{{ $workOrder->vehicle->customer->phone }}</div>
            </flux:card>

            <flux:card>
                <div class="text-sm text-neutral-500">Status</div>
                <flux:badge :variant="$workOrder->status->badgeVariant()">
                    {{ $workOrder->status->label() }}
                </flux:badge>
            </flux:card>

            <flux:card>
                <div class="text-sm text-neutral-500">Technician</div>
                <div class="font-medium">
                    {{ $workOrder->assignedTo?->name ?? 'Unassigned' }}
                </div>
            </flux:card>
        </div>

        <div class="grid gap-4 md:grid-cols-2">
            <flux:card>
                <div class="text-sm text-neutral-500">Date In</div>
                <div class="font-medium">{{ $workOrder->date_in?->format('M d, Y') }}</div>
            </flux:card>
            <flux:card>
                <div class="text-sm text-neutral-500">Date Out</div>
                <div class="font-medium">{{ $workOrder->date_out?->format('M d, Y') ?? '—' }}</div>
            </flux:card>
        </div>

        <flux:card class="mb-4">
            <flux:heading size="md" class="mb-2">Problem / Complaint</flux:heading>
            <flux:text>{{ $workOrder->problem }}</flux:text>
        </flux:card>

        @if ($workOrder->notes)
        <flux:card class="mb-4">
            <flux:heading size="md" class="mb-2">Notes</flux:heading>
            <flux:text>{{ $workOrder->notes }}</flux:text>
        </flux:card>
        @endif

        @if ($technicians->isNotEmpty())
        <form method="POST" action="{{ route('work-orders.update', ['work_order' => $workOrder, 'current_team' => auth()->user()->currentTeam->slug]) }}" class="flux:field mb-4">
            @csrf
            @method('PUT')

            <flux:field>
                <flux:label for="assigned_to">Reassign Technician</flux:label>
                <div class="flex gap-2">
                    <flux:select name="assigned_to" id="assigned_to" class="flex-1">
                        <option value="">Unassigned</option>
                        @foreach ($technicians as $tech)
                            <option value="{{ $tech->id }}" {{ $workOrder->assigned_to == $tech->id ? 'selected' : '' }}>
                                {{ $tech->name }}
                            </option>
                        @endforeach
                    </flux:select>
                    <flux:button type="submit" variant="primary">Update</flux:button>
                </div>
            </flux:field>
        </form>
        @endif

        <div class="flex items-center justify-between mb-2">
            <flux:heading size="lg">Line Items</flux:heading>
            <a href="{{ route('work-orders.items.create', ['work_order' => $workOrder, 'current_team' => auth()->user()->currentTeam->slug]) }}" class="flux:button size="sm" variant="primary" icon="plus">
                Add Line Item
            </a>
        </div>

        @if ($workOrder->items->isEmpty())
            <flux:card variant="ghost">
                <flux:text class="text-neutral-500">No line items yet.</flux:text>
                <div class="mt-2">
                    <a href="{{ route('work-orders.items.create', ['work_order' => $workOrder, 'current_team' => auth()->user()->currentTeam->slug]) }}" class="text-sm text-primary-600 hover:underline">
                        Add your first line item →
                    </a>
                </div>
            </flux:card>
        @else
            <ul class="divide-y divide-neutral-200 rounded-xl border border-neutral-200 dark:divide-neutral-700 dark:border-neutral-700">
                @foreach ($workOrder->items as $item)
                    <li class="flex items-center justify-between p-4">
                        <div class="flex-1">
                            <div class="font-medium">{{ $item->description }}</div>
                            <div class="text-sm text-neutral-500">
                                <span class="px-2 py-0.5 rounded text-xs bg-{{ $item->type === 'service' ? 'blue' : 'green' }}-100 text-{{ $item->type === 'service' ? 'blue' : 'green' }}-700">
                                    {{ ucfirst($item->type) }}
                                </span>
                                Qty: {{ $item->quantity }} × UGX {{ number_format($item->unit_price, 0) }}
                                @if ($item->unit_cost > 0)
                                    • Cost: UGX {{ number_format($item->unit_cost, 0) }}
                                @endif
                                @if ($item->time_value > 0)
                                    • Labour: {{ $item->time_value }} min
                                @endif
                                @if ($item->performed_by)
                                    • By: {{ $item->performedBy?->name ?? 'Technician' }}
                                @endif
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="font-medium text-right">
                                UGX {{ number_format($item->revenue(), 0) }}
                                <span class="text-sm text-neutral-500 ml-2">(Profit: UGX {{ number_format($item->revenue() - $item->cashCost(), 0) }})</span>
                            </div>
                            <div class="flex items-center gap-1">
                                <a href="{{ route('work-orders.items.edit', ['work_order' => $workOrder, 'item' => $item, 'current_team' => auth()->user()->currentTeam->slug]) }}" class="text-sm text-blue-600 hover:text-blue-800">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('work-orders.items.destroy', ['work_order' => $workOrder, 'item' => $item, 'current_team' => auth()->user()->currentTeam->slug]) }}" onsubmit="return confirm('Delete this line item?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm text-red-600 hover:text-red-800">Delete</button>
                                </form>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>

            <div class="mt-4 p-4 bg-neutral-50 dark:bg-neutral-800 rounded-lg">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                    <flux:card class="p-4">
                        <div class="text-sm text-neutral-500">Total Revenue</div>
                        <div class="font-bold text-xl text-blue-900 dark:text-blue-100">UGX {{ number_format($workOrder->revenue(), 0) }}</div>
                    </flux:card>
                    <flux:card class="p-4">
                        <div class="text-sm text-neutral-500">Parts Cost</div>
                        <div class="font-bold text-xl text-orange-900 dark:text-orange-100">UGX {{ number_format($workOrder->items()->where('type', 'part')->get()->sum(fn ($i) => $i->cashCost()), 0) }}</div>
                    </flux:card>
                    <flux:card class="p-4">
                        <div class="text-sm text-neutral-500">Labour Cost</div>
                        <div class="font-bold text-xl text-purple-900 dark:text-purple-100">UGX {{ number_format($workOrder->items()->where('type', 'service')->get()->sum(fn ($i) => $i->cashCost()), 0) }}</div>
                    </flux:card>
                    <flux:card class="p-4">
                        <div class="text-sm text-neutral-500">Total Cost</div>
                        <div class="font-bold text-xl text-red-900 dark:text-red-100">UGX {{ number_format($workOrder->cashCost(), 0) }}</div>
                    </flux:card>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    <flux:card class="p-4" variant="{{ $workOrder->cashProfit() >= 0 ? 'success' : 'danger' }}">
                        <div class="text-sm text-neutral-500">Cash Profit</div>
                        <div class="font-bold text-2xl">UGX {{ number_format($workOrder->cashProfit(), 0) }}</div>
                        <div class="text-xs text-neutral-500 mt-1">{{ $workOrder->revenue() > 0 ? number_format(($workOrder->cashProfit() / $workOrder->revenue()) * 100, 1) : 0 }}% margin</div>
                    </flux:card>
                    <flux:card class="p-4">
                        <div class="text-sm text-neutral-500">Labour Time</div>
                        <div class="font-bold text-2xl">{{ $workOrder->items->sum('time_value') }} min</div>
                        <div class="text-xs text-neutral-500 mt-1">{{ $workOrder->items->sum('time_value') > 0 ? round($workOrder->items->sum('time_value') / 60, 1) : 0 }} hours</div>
                    </flux:card>
                    <flux:card class="p-4" variant="{{ $workOrder->trueProfit() >= 0 ? 'success' : 'danger' }}">
                        <div class="text-sm text-neutral-500">True Profit (after labour)</div>
                        <div class="font-bold text-2xl">UGX {{ number_format($workOrder->trueProfit(), 0) }}</div>
                    </flux:card>
                </div>
            </div>
        @endif
    </div>
</x-layouts::app>