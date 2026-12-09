<x-layouts::app :title="$customer->name">
    <div class="flex w-full flex-1 flex-col gap-4">
        <div class="flex items-center justify-between">
            <flux:heading size="xl">{{ $customer->name }}</flux:heading>
            <a href="{{ route('customers.index') }}" class="text-sm text-neutral-500 hover:underline">
                ← Back to search
            </a>
        </div>

        <flux:card class="mb-4">
            <div class="grid gap-4 md:grid-cols-3">
                <div>
                    <flux:text class="text-sm text-neutral-500">Phone</flux:text>
                    <flux:text class="font-medium">{{ $customer->phone }}</flux:text>
                </div>
                <div>
                    <flux:text class="text-sm text-neutral-500">Vehicles</flux:text>
                    <flux:text class="font-medium">{{ $customer->vehicles->count() }}</flux:text>
                </div>
                @if ($customer->notes)
                <div class="md:col-span-3">
                    <flux:text class="text-sm text-neutral-500">Notes</flux:text>
                    <flux:text>{{ $customer->notes }}</flux:text>
                </div>
                @endif
            </div>
        </flux:card>

        <flux:heading size="lg">{{ $customer->vehicles->count() }} Vehicle{{ $customer->vehicles->count() !== 1 ? 's' : '' }}</flux:heading>

        @if ($customer->vehicles->isEmpty())
            <flux:card variant="ghost">
                <flux:text class="text-neutral-500">No vehicles yet.</flux:text>
                <div class="mt-2">
                    <a href="{{ route('vehicles.create', ['customer' => $customer->id]) }}" class="text-sm text-primary-600 hover:underline">
                        Add first vehicle →
                    </a>
                </div>
            </flux:card>
        @else
            <ul class="divide-y divide-neutral-200 rounded-xl border border-neutral-200 dark:divide-neutral-700 dark:border-neutral-700">
                @foreach ($customer->vehicles as $vehicle)
                    <li class="flex items-center justify-between p-4">
                        <div>
                            <div class="font-medium">{{ $vehicle->year }} {{ $vehicle->make }} {{ $vehicle->model }}</div>
                            <div class="text-sm text-neutral-500">
                                {{ $vehicle->license_plate }} • {{ $vehicle->vin }}
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('work-orders.create', ['vehicle' => $vehicle->id]) }}"
                               class="flux:button size="sm" variant="primary">
                                New Work Order
                            </a>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</x-layouts::app>