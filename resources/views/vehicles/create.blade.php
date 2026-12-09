<x-layouts::app :title="__('Add Vehicle')">
    <div class="flex w-full flex-1 flex-col gap-4">
        <div class="flex items-center justify-between">
            <flux:heading size="xl">{{ $customer ? 'Add Vehicle for ' . $customer->name : 'Add Vehicle' }}</flux:heading>
            @if ($customer)
                <a href="{{ route('customers.show', $customer) }}" class="text-sm text-neutral-500 hover:underline">
                    ← Back to {{ $customer->name }}
                </a>
            @else
                <a href="{{ route('customers.index') }}" class="text-sm text-neutral-500 hover:underline">
                    ← Back to customers
                </a>
            @endif
        </div>

        <form method="POST" action="{{ route('vehicles.store') }}" class="flux:field max-w-xl">
            @csrf

            @if ($customer)
                <input type="hidden" name="customer_id" value="{{ $customer->id }}">
            @else
                <flux:field>
                    <flux:label for="customer_id">{{ __('Customer') }}</flux:label>
                    <flux:select name="customer_id" id="customer_id" required>
                        <option value="">Select a customer</option>
                        @foreach ($customers as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </flux:select>
                </flux:field>
            @endif

            <flux:field>
                <flux:label for="plate">{{ __('License Plate') }}</flux:label>
                <flux:input name="plate" id="plate" required uppercase placeholder="ABC123" />
            </flux:field>

            <div class="grid gap-4 md:grid-cols-3">
                <flux:field>
                    <flux:label for="make">{{ __('Make') }}</flux:label>
                    <flux:input name="make" id="make" required placeholder="Toyota" />
                </flux:field>
                <flux:field>
                    <flux:label for="model">{{ __('Model') }}</flux:label>
                    <flux:input name="model" id="model" required placeholder="Camry" />
                </flux:field>
                <flux:field>
                    <flux:label for="year">{{ __('Year') }}</flux:label>
                    <flux:input name="year" id="year" type="number" required min="1900" max="{{ date('Y') + 1 }}" placeholder="{{ date('Y') }}" />
                </flux:field>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <flux:field>
                    <flux:label for="engine">{{ __('Engine') }}</flux:label>
                    <flux:input name="engine" id="engine" placeholder="2.5L 4-cyl" />
                </flux:field>
                <flux:field>
                    <flux:label for="mileage">{{ __('Mileage') }}</flux:label>
                    <flux:input name="mileage" id="mileage" type="number" min="0" placeholder="125,000" />
                </flux:field>
            </div>

            <flux:button type="submit" variant="primary" class="mt-2">
                {{ $customer ? 'Add Vehicle' : 'Create Vehicle' }}
            </flux:button>
        </form>
    </div>
</x-layouts::app>