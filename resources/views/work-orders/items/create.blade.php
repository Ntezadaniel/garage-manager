<x-layouts::app :title="'Add Line Item - Work Order #' . $workOrder->id">
    <div class="flex w-full flex-1 flex-col gap-4">
        <div class="flex items-center justify-between">
            <flux:heading size="xl">Add Line Item</flux:heading>
            <a href="{{ route('work-orders.show', ['work_order' => $workOrder, 'current_team' => auth()->user()->currentTeam->slug]) }}" class="text-sm text-neutral-500 hover:underline">
                ← Back to Work Order #{{ $workOrder->id }}
            </a>
        </div>

        <flux:card class="mb-4 bg-primary-50 dark:bg-primary-900/20">
            <div class="flex items-center justify-between">
                <div>
                    <div class="font-medium">{{ $workOrder->vehicle->year }} {{ $workOrder->vehicle->make }} {{ $workOrder->vehicle->model }}</div>
                    <div class="text-sm text-neutral-500">{{ $workOrder->vehicle->license_plate }} • {{ $workOrder->vehicle->customer->name }}</div>
                </div>
                <flux:badge :variant="$workOrder->status->badgeVariant()">
                    {{ $workOrder->status->label() }}
                </flux:badge>
            </div>
        </flux:card>

        <form method="POST" action="{{ route('work-orders.items.store', ['work_order' => $workOrder, 'current_team' => auth()->user()->currentTeam->slug]) }}" class="flux:field max-w-2xl">
            @csrf

            <flux:field>
                <flux:label for="type">{{ __('Type') }}</flux:label>
                <flux:select name="type" id="type" required>
                    <option value="service">{{ __('Service / Labour') }}</option>
                    <option value="part">{{ __('Part') }}</option>
                </flux:select>
            </flux:field>

            <flux:field>
                <flux:label for="description">{{ __('Description') }}</flux:label>
                <flux:input name="description" id="description" type="text" required placeholder="e.g., Brake pad replacement, Oil filter, Diagnostic fee" />
            </flux:field>

            <div class="grid gap-4 md:grid-cols-3">
                <flux:field>
                    <flux:label for="quantity">{{ __('Quantity') }}</flux:label>
                    <flux:input name="quantity" id="quantity" type="number" min="1" step="1" required value="1" />
                </flux:field>

                <flux:field>
                    <flux:label for="unit_price">{{ __('Selling Price (UGX)') }}</flux:label>
                    <flux:input name="unit_price" id="unit_price" type="number" min="0" step="100" required placeholder="0" />
                </flux:field>

                <flux:field>
                    <flux:label for="unit_cost">{{ __('Your Cost (UGX)') }}</flux:label>
                    <flux:input name="unit_cost" id="unit_cost" type="number" min="0" step="100" required placeholder="0" />
                </flux:field>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <flux:field>
                    <flux:label for="time_value">{{ __('Labour Time (minutes)') }}</flux:label>
                    <flux:input name="time_value" id="time_value" type="number" min="0" step="1" placeholder="0" />
                    <p class="text-sm text-neutral-500 mt-1">Time spent on this service (for true profit calculation)</p>
                </flux:field>

                <flux:field>
                    <flux:label for="performed_by">{{ __('Performed By') }}</flux:label>
                    <flux:select name="performed_by" id="performed_by">
                        <option value="">Select technician</option>
                        @foreach ($workOrder->team->members()->wherePivot('role', '!=', 'owner')->get(['users.id', 'users.name']) as $tech)
                            <option value="{{ $tech->id }}">{{ $tech->name }}</option>
                        @endforeach
                    </flux:select>
                </flux:field>
            </div>

            <div class="mt-4 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
                <div class="text-sm font-medium text-blue-900 dark:text-blue-100 mb-2">Preview</div>
                <div class="grid grid-cols-4 gap-4 text-sm">
                    <div>
                        <span class="text-neutral-500">Revenue:</span>
                        <span id="preview-revenue" class="font-medium ml-2">UGX 0</span>
                    </div>
                    <div>
                        <span class="text-neutral-500">Cost:</span>
                        <span id="preview-cost" class="font-medium ml-2">UGX 0</span>
                    </div>
                    <div>
                        <span class="text-neutral-500">Cash Profit:</span>
                        <span id="preview-profit" class="font-medium ml-2">UGX 0</span>
                    </div>
                    <div>
                        <span class="text-neutral-500">Labour Value:</span>
                        <span id="preview-time" class="font-medium ml-2">0 min</span>
                    </div>
                </div>
            </div>

            <div class="flex gap-2 mt-4">
                <flux:button type="submit" variant="primary">
                    Add Line Item
                </flux:button>
                <a href="{{ route('work-orders.show', ['work_order' => $workOrder, 'current_team' => auth()->user()->currentTeam->slug]) }}" class="flux:button variant="outline"">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-layouts::app>

<script>
    function updatePreview() {
        const qty = parseFloat(document.getElementById('quantity').value) || 0;
        const price = parseFloat(document.getElementById('unit_price').value) || 0;
        const cost = parseFloat(document.getElementById('unit_cost').value) || 0;
        const time = parseInt(document.getElementById('time_value').value) || 0;

        const revenue = qty * price;
        const totalCost = qty * cost;
        const profit = revenue - totalCost;

        document.getElementById('preview-revenue').textContent = 'UGX ' + revenue.toLocaleString();
        document.getElementById('preview-cost').textContent = 'UGX ' + totalCost.toLocaleString();
        document.getElementById('preview-profit').textContent = 'UGX ' + profit.toLocaleString();
        document.getElementById('preview-time').textContent = time + ' min';
    }

    ['quantity', 'unit_price', 'unit_cost', 'time_value'].forEach(id => {
        document.getElementById(id).addEventListener('input', updatePreview);
    });

    updatePreview();
</script>