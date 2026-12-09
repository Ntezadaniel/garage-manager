<x-layouts::app :title="__('Work Orders')">
    <livewire:pages::teams.pending-invitations-modal />

    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-blue-900 dark:text-blue-100">
                    {{ __('Work Orders') }}
                </h1>
                <p class="mt-1 text-blue-600 dark:text-blue-300">
                    {{ __('Manage your workshop work orders') }}
                </p>
            </div>
            <flux:button variant="primary" icon="plus" wire:navigate href="{{ route('work-orders.create', $teamParam ?? []) }}">
                {{ __('New Work Order') }}
            </flux:button>
        </div>

        <!-- Status Filter -->
        <div class="flex flex-wrap gap-2">
            @foreach(['all' => __('All'), 'booked' => __('Booked'), 'in_progress' => __('In Progress'), 'completed' => __('Completed'), 'invoiced' => __('Invoiced')] as $key => $label)
                <a href="{{ $key === 'all' ? route('work-orders.index', $teamParam ?? []) : route('work-orders.index', array_merge(['status' => $key], $teamParam ?? [])) }}"
                   class="px-4 py-2 rounded-lg text-sm font-medium transition-colors
                       {{ request()->query('status') === $key || ($key === 'all' && !request()->query('status'))
                           ? 'bg-blue-600 text-white'
                           : 'bg-white dark:bg-blue-950 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-800 hover:bg-blue-50 dark:hover:bg-blue-900/30' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <!-- Work Orders Table -->
        <div class="flex-1 overflow-hidden rounded-xl border border-blue-100 dark:border-blue-900 bg-white dark:bg-blue-950">
            @if ($workOrders->isEmpty())
                <div class="flex h-full items-center justify-center">
                    <div class="text-center py-12">
                        <flux:icon name="clipboard-document-list" class="mx-auto h-12 w-12 text-blue-300 dark:text-blue-700" />
                        <h3 class="mt-4 text-lg font-medium text-blue-700 dark:text-blue-300">
                            {{ __('No work orders found') }}
                        </h3>
                        <p class="mt-1 text-blue-500 dark:text-blue-400">
                            {{ __('Get started by creating your first work order.') }}
                        </p>
                        <flux:button variant="primary" class="mt-4" icon="plus" wire:navigate href="{{ route('work-orders.create', $teamParam ?? []) }}">
                            {{ __('Create Work Order') }}
                        </flux:button>
                    </div>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-blue-50 dark:bg-blue-900/50 border-b border-blue-100 dark:border-blue-900">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-blue-700 dark:text-blue-300 uppercase tracking-wider">
                                    {{ __('Work Order') }}
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-blue-700 dark:text-blue-300 uppercase tracking-wider">
                                    {{ __('Customer') }}
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-blue-700 dark:text-blue-300 uppercase tracking-wider">
                                    {{ __('Vehicle') }}
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-blue-700 dark:text-blue-300 uppercase tracking-wider">
                                    {{ __('Technician') }}
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-blue-700 dark:text-blue-300 uppercase tracking-wider">
                                    {{ __('Status') }}
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-blue-700 dark:text-blue-300 uppercase tracking-wider">
                                    {{ __('Total') }}
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-blue-700 dark:text-blue-300 uppercase tracking-wider">
                                    {{ __('Date In') }}
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-blue-700 dark:text-blue-300 uppercase tracking-wider">
                                    {{ __('Date Out') }}
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-blue-700 dark:text-blue-300 uppercase tracking-wider">
                                    {{ __('Actions') }}
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-blue-100 dark:divide-blue-900">
                            @foreach ($workOrders as $workOrder)
                                <tr class="hover:bg-blue-50 dark:hover:bg-blue-900/30 transition-colors">
                                    <td class="px-4 py-3">
                                        <a href="{{ route('work-orders.show', array_merge(['work_order' => $workOrder], $teamParam ?? [])) }}" class="font-medium text-blue-900 dark:text-blue-100 hover:text-blue-700 dark:hover:text-blue-300">
                                            #{{ $workOrder->id }}
                                        </a>
                                    </td>
                                    <td class="px-4 py-3 text-blue-700 dark:text-blue-300">
                                        {{ $workOrder->vehicle->customer->name ?? '—' }}
                                    </td>
                                    <td class="px-4 py-3 text-blue-700 dark:text-blue-300">
                                        {{ $workOrder->vehicle->make }} {{ $workOrder->vehicle->model }} ({{ $workOrder->vehicle->year }})
                                    </td>
                                    <td class="px-4 py-3 text-blue-700 dark:text-blue-300">
                                        {{ $workOrder->assignedTo?->name ?? 'Unassigned' }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <flux:badge :variant="$workOrder->status->badgeVariant()">
                                            {{ $workOrder->status->label() }}
                                        </flux:badge>
                                    </td>
                                    <td class="px-4 py-3 font-medium text-blue-900 dark:text-blue-100">
                                        UGX {{ number_format($workOrder->items->sum(fn($item) => $item->revenue()) ?? 0, 0) }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-blue-500 dark:text-blue-400">
                                        {{ $workOrder->date_in->format('M d, Y') }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-blue-500 dark:text-blue-400">
                                        {{ $workOrder->date_out?->format('M d, Y') ?? '—' }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('work-orders.show', array_merge(['work_order' => $workOrder], $teamParam ?? [])) }}"
                                               class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300">
                                                {{ __('View') }}
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="px-4 py-3 border-t border-blue-100 dark:border-blue-900">
                    {{ $workOrders->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts::app>