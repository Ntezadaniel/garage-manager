<x-layouts::app :title="__('New Customer')">
    <div class="flex w-full flex-1 flex-col gap-4">
        <div class="flex items-center justify-between">
            <flux:heading size="xl">{{ __('New Customer') }}</flux:heading>
            <a href="{{ route('customers.index') }}" class="text-sm text-neutral-500 hover:underline">
                ← Back to customers
            </a>
        </div>

        <form method="POST" action="{{ route('customers.store') }}" class="flux:field max-w-2xl">
            @csrf

            <flux:field>
                <flux:label for="name">{{ __('Name') }}</flux:label>
                <flux:input name="name" id="name" type="text" required placeholder="John Smith" autofocus />
            </flux:field>

            <flux:field>
                <flux:label for="phone">{{ __('Phone') }}</flux:label>
                <flux:input name="phone" id="phone" type="tel" required placeholder="555-0123" />
            </flux:field>

            <flux:field>
                <flux:label for="email">{{ __('Email') }}</flux:label>
                <flux:input name="email" id="email" type="email" placeholder="john@example.com" />
            </flux:field>

            <flux:field>
                <flux:label for="address">{{ __('Address') }}</flux:label>
                <flux:textarea name="address" id="address" rows="2" placeholder="123 Main St, City, State" />
            </flux:field>

            <flux:button type="submit" variant="primary" class="mt-2">
                Create Customer
            </flux:button>
        </form>
    </div>
</x-layouts::app>