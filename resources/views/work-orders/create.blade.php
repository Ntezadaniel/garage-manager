<x-layouts::app :title="__('New Work Order')">
    <div class="flex w-full flex-1 flex-col gap-4">
        <div class="flex items-center justify-between">
            <flux:heading size="xl">{{ $vehicle ? 'New Work Order' : 'New Work Order' }}</flux:heading>
            @if ($vehicle)
                <a href="{{ route('customers.show', $vehicle->customer) }}" class="text-sm text-neutral-500 hover:underline">
                    ← Back to {{ $vehicle->customer->name }}
                </a>
            @else
                <a href="{{ route('customers.index') }}" class="text-sm text-neutral-500 hover:underline">
                    ← Back to customers
                </a>
            @endif
        </div>

        @if ($vehicle)
            <flux:card class="mb-4 bg-primary-50 dark:bg-primary-900/20">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="font-medium">{{ $vehicle->year }} {{ $vehicle->make }} {{ $vehicle->model }}</div>
                        <div class="text-sm text-neutral-500">{{ $vehicle->license_plate }} • {{ $vehicle->customer->name }}</div>
                    </div>
                    <div class="text-right text-sm text-neutral-500">
                        {{ $vehicle->mileage ? number_format($vehicle->mileage) . ' mi' : 'No mileage' }}
                    </div>
                </div>
            </flux:card>
        @endif

        <form method="POST" action="{{ route('work-orders.store') }}" class="flux:field max-w-2xl">
            @csrf

            @if ($vehicle)
                <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">
            @else
                <flux:field>
                    <flux:label for="vehicle_id">{{ __('Vehicle') }}</flux:label>
                    <flux:select name="vehicle_id" id="vehicle_id" required>
                        <option value="">Select a vehicle</option>
                    </flux:select>
                </flux:field>
            @endif

            <flux:field>
                <flux:label for="date_in">{{ __('Date In') }}</flux:label>
                <flux:input name="date_in" id="date_in" type="date" required value="{{ now()->format('Y-m-d') }}" />
            </flux:field>

            <flux:field>
                <flux:label for="problem">{{ __('Problem / Complaint') }}</flux:label>
                <flux:textarea name="problem" id="problem" required rows="3" placeholder="Customer states..." />
            </flux:field>

            <flux:field>
                <flux:label for="notes">{{ __('Internal Notes') }}</flux:label>
                <flux:textarea name="notes" id="notes" rows="2" placeholder="Tech notes, parts needed, etc." />
            </flux:field>

            @if ($technicians->isNotEmpty())
                <flux:field>
                    <flux:label for="assigned_to">{{ __('Assign Technician') }}</flux:label>
                    <flux:select name="assigned_to" id="assigned_to">
                        <option value="">Unassigned</option>
                        @foreach ($technicians as $tech)
                            <option value="{{ $tech->id }}">{{ $tech->name }}</option>
                        @endforeach
                    </flux:select>
                </flux:field>
            @endif

            <flux:button type="submit" variant="primary" class="mt-2">
                Create Work Order
            </flux:button>
        </form>
    </div>
</x-layouts::app>