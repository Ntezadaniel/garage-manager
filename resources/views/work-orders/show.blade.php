<x-layouts::app :title="Work Order #{{ $workOrder->id }}">
    <div class="flex w-full flex-1 flex-col gap-4">
        <div class="flex items-center justify-between">
            <flux:heading size="xl">Work Order #{{ $workOrder->id }}</flux:heading>
            <a href="{{ route('customers.show', $workOrder->vehicle->customer) }}" class="text-sm text-neutral-500 hover:underline">
                ← Back to {{ $workOrder->vehicle->customer->name }}
            </a>
        </div>

        <div class="grid gap-4 md:grid-cols-3">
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
                <flux:badge variant="{{ $workOrder->status === 'open' ? 'success' : ($workOrder->status === 'in_progress' ? 'info' : 'neutral') }}">
                    {{ ucfirst(str_replace('_', ' ', $workOrder->status)) }}
                </flux:badge>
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

        <flux:heading size="lg" class="mb-2">Line Items</flux:heading>

        @if ($workOrder->items->isEmpty())
            <flux:card variant="ghost">
                <flux:text class="text-neutral-500">No line items yet.</flux:text>
            </flux:card>
        @else
            <ul class="divide-y divide-neutral-200 rounded-xl border border-neutral-200 dark:divide-neutral-700 dark:border-neutral-700">
                @foreach ($workOrder->items as $item)
                    <li class="flex items-center justify-between p-4">
                        <div class="flex-1">
                            <div class="font-medium">{{ $item->description }}</div>
                            <div class="text-sm text-neutral-500">
                                Qty: {{ $item->qty }} × ${{ number_format($item->unit_price / 100, 2) }}
                                @if ($item->cost_cents > 0)
                                    • Cost: ${{ number_format($item->cost_cents / 100, 2) }}
                                @endif
                                @if ($item->time_minutes > 0)
                                    • {{ $item->time_minutes }} min
                                @endif
                            </div>
                        </div>
                        <div class="font-medium text-right">
                            ${{ number_format($item->revenue() / 100, 2) }}
                        </div>
                    </li>
                @endforeach
            </ul>

            <div class="mt-4 text-right">
                <flux:card class="inline-block p-4">
                    <div class="text-sm text-neutral-500">Revenue</div>
                    <div class="font-bold text-xl">${{ number_format($workOrder->revenue() / 100, 2) }}</div>
                </flux:card>
                <flux:card class="inline-block p-4 ml-2">
                    <div class="text-sm text-neutral-500">Cash Cost</div>
                    <div class="font-bold text-xl">${{ number_format($workOrder->cashCost() / 100, 2) }}</div>
                </flux:card>
                <flux:card class="inline-block p-4 ml-2" variant="{{ $workOrder->cashProfit() >= 0 ? 'success' : 'danger' }}">
                    <div class="text-sm text-neutral-500">Cash Profit</div>
                    <div class="font-bold text-xl">${{ number_format($workOrder->cashProfit() / 100, 2) }}</div>
                </flux:card>
            </div>
        @endif
    </div>
</x-layouts::app>