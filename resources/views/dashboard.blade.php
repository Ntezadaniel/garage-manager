<x-layouts::app :title="__('Dashboard')">
    <livewire:pages::teams.pending-invitations-modal />

    <?php $currentTeam = auth()->user()->currentTeam; $teamParam = $currentTeam ? ['current_team' => $currentTeam->slug] : []; ?>

    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">
        <!-- Header Section -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-blue-900 dark:text-blue-100">
                    {{ __('Dashboard') }}
                </h1>
                <p class="mt-1 text-blue-600 dark:text-blue-300">
                    {{ __('Welcome back, :name', ['name' => auth()->user()->name]) }}
                </p>
            </div>
            <div class="flex items-center gap-3">
                <flux:button variant="primary" icon="plus" wire:navigate href="{{ route('work-orders.create', $teamParam) }}">
                    {{ __('New Work Order') }}
                </flux:button>
                <flux:button variant="outline" icon="user-plus" wire:navigate href="{{ route('customers.create', $teamParam) }}">
                    {{ __('New Customer') }}
                </flux:button>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-6">
            <x-dashboard-stat-card
                title="{{ __('Active Work Orders') }}"
                :value="$activeWorkOrdersCount ?? 0"
                icon="clipboard-document-list"
                color="blue"
                href="{{ route('work-orders.index', $teamParam) }}"
            />
            <x-dashboard-stat-card
                title="{{ __('Completed This Month') }}"
                :value="$completedThisMonthCount ?? 0"
                icon="check-circle"
                color="green"
                href="{{ route('work-orders.index', array_merge(['status' => 'completed'], $teamParam)) }}"
            />
            <x-dashboard-stat-card
                title="{{ __('Total Customers') }}"
                :value="$totalCustomersCount ?? 0"
                icon="user-group"
                color="purple"
                href="{{ route('customers.index', $teamParam) }}"
            />
            <x-dashboard-stat-card
                title="{{ __('Revenue This Month') }}"
                :value="$revenueThisMonth"
                icon="currency-dollar"
                color="orange"
                :format-value="fn ($v) => 'UGX ' . number_format($v, 0)"
            />
            <x-dashboard-stat-card
                title="{{ __('Cost This Month') }}"
                :value="$costThisMonth"
                icon="credit-card"
                color="red"
                :format-value="fn ($v) => 'UGX ' . number_format($v, 0)"
            />
            <x-dashboard-stat-card
                title="{{ __('Profit This Month') }}"
                :value="$profitThisMonth"
                :color="$profitThisMonth >= 0 ? 'green' : 'red'"
                icon="chart-bar"
                :format-value="fn ($v) => 'UGX ' . number_format($v, 0)"
            />
        </div>

        <!-- Profit Margin Card -->
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <flux:card class="col-span-1 sm:col-span-2 lg:col-span-2 p-6 bg-gradient-to-r from-blue-50 to-green-50 dark:from-blue-900/30 dark:to-green-900/30 border border-blue-200 dark:border-blue-800">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-blue-900 dark:text-blue-100">{{ __('Profit Margin') }}</h3>
                        <p class="text-sm text-blue-600 dark:text-blue-400 mt-1">{{ __('Percentage of revenue kept as profit') }}</p>
                    </div>
                    <div class="text-center">
                        <div class="text-5xl font-bold text-green-700 dark:text-green-300">{{ $profitMargin }}%</div>
                        <div class="text-xs text-green-500 dark:text-green-400">{{ $profitMargin >= 30 ? 'Excellent' : ($profitMargin >= 15 ? 'Good' : 'Needs Improvement') }}</div>
                    </div>
                </div>
                <div class="mt-4 h-4 bg-blue-100 dark:bg-blue-800 rounded-full overflow-hidden">
                    <div class="h-full bg-green-500 rounded-full transition-all" style="width: {{ min($profitMargin, 100) }}%"></div>
                </div>
            </flux:card>

            <flux:card class="p-6 bg-gradient-to-r from-purple-50 to-pink-50 dark:from-purple-900/30 dark:to-pink-900/30 border border-purple-200 dark:border-purple-800">
                <h3 class="text-lg font-semibold text-purple-900 dark:text-purple-100 mb-2">{{ __('Business Health') }}</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-purple-600 dark:text-purple-400">{{ __('Revenue') }}</span>
                        <span class="font-medium text-purple-900 dark:text-purple-100">UGX {{ number_format($revenueThisMonth, 0) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-purple-600 dark:text-purple-400">{{ __('Costs') }}</span>
                        <span class="font-medium text-purple-900 dark:text-purple-100">UGX {{ number_format($costThisMonth, 0) }}</span>
                    </div>
                    <div class="flex justify-between border-t border-purple-200 dark:border-purple-800 pt-2">
                        <span class="text-purple-600 dark:text-purple-400">{{ __('Net Profit') }}</span>
                        <span class="font-bold text-{{ $profitThisMonth >= 0 ? 'green' : 'red' }}-700 dark:text-{{ $profitThisMonth >= 0 ? 'green' : 'red' }}-300">UGX {{ number_format($profitThisMonth, 0) }}</span>
                    </div>
                </div>
            </flux:card>
        </div>

        <!-- Main Content Grid -->
        <div class="grid gap-4 lg:grid-cols-3">
            <!-- Recent Work Orders -->
            <div class="lg:col-span-2 flex flex-col">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-blue-900 dark:text-blue-100">
                        {{ __('Recent Work Orders') }}
                    </h2>
                    <flux:button variant="ghost" size="sm" wire:navigate href="{{ route('work-orders.index', $teamParam) }}">
                        {{ __('View All') }}
                    </flux:button>
                </div>
                <div class="mt-4 flex-1 overflow-hidden rounded-xl border border-blue-100 dark:border-blue-900 bg-white dark:bg-blue-950">
                    @if ($recentWorkOrders->isEmpty())
                        <div class="flex h-full items-center justify-center">
                            <div class="text-center py-12">
                                <flux:icon name="clipboard-document-list" class="mx-auto h-12 w-12 text-blue-300 dark:text-blue-700" />
                                <h3 class="mt-4 text-lg font-medium text-blue-700 dark:text-blue-300">
                                    {{ __('No work orders yet') }}
                                </h3>
                                <p class="mt-1 text-blue-500 dark:text-blue-400">
                                    {{ __('Get started by creating your first work order.') }}
                                </p>
                                <flux:button variant="primary" class="mt-4" icon="plus" wire:navigate href="{{ route('work-orders.create') }}">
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
                                            {{ __('Status') }}
                                        </th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-blue-700 dark:text-blue-300 uppercase tracking-wider">
                                            {{ __('Total') }}
                                        </th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-blue-700 dark:text-blue-300 uppercase tracking-wider">
                                            {{ __('Date') }}
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-blue-100 dark:divide-blue-900">
                                    @foreach ($recentWorkOrders as $workOrder)
                                        <tr class="hover:bg-blue-50 dark:hover:bg-blue-900/30 transition-colors">
                                            <td class="px-4 py-3">
                                                <a href="{{ route('work-orders.show', array_merge(['work_order' => $workOrder], $teamParam)) }}" class="font-medium text-blue-900 dark:text-blue-100 hover:text-blue-700 dark:hover:text-blue-300">
                                                    #{{ $workOrder->id }}
                                                </a>
                                            </td>
                                            <td class="px-4 py-3 text-blue-700 dark:text-blue-300">
                                                {{ $workOrder->vehicle->customer->name ?? '—' }}
                                            </td>
                                            <td class="px-4 py-3 text-blue-700 dark:text-blue-300">
                                                {{ $workOrder->vehicle->make }} {{ $workOrder->vehicle->model }} ({{ $workOrder->vehicle->year }})
                                            </td>
                                            <td class="px-4 py-3">
                                                <flux:badge :variant="$workOrder->status->badgeVariant()">
                                                    {{ $workOrder->status->label() }}
                                                </flux:badge>
                                            </td>
                                            <td class="px-4 py-3 font-medium text-blue-900 dark:text-blue-100">
                                                UGX {{ number_format($workOrder->total_revenue ?? 0, 0) }}
                                            </td>
                                            <td class="px-4 py-3 text-sm text-blue-500 dark:text-blue-400">
                                                {{ $workOrder->created_at->format('M d, Y') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Sidebar Cards -->
            <div class="space-y-4">
                <!-- Quick Actions -->
                <div class="rounded-xl border border-blue-100 dark:border-blue-900 bg-white dark:bg-blue-950 p-4">
                    <h3 class="text-lg font-semibold text-blue-900 dark:text-blue-100 mb-4">
                        {{ __('Quick Actions') }}
                    </h3>
                    <div class="space-y-2">
                        <flux:button variant="outline" class="w-full justify-start gap-3" icon="plus" wire:navigate href="{{ route('work-orders.create', $teamParam) }}">
                            <div class="flex-1 text-left">
                                <p class="font-medium text-blue-700 dark:text-blue-300">{{ __('Create Work Order') }}</p>
                                <p class="text-xs text-blue-500 dark:text-blue-400">{{ __('Start a new repair job') }}</p>
                            </div>
                        </flux:button>
                        <flux:button variant="outline" class="w-full justify-start gap-3" icon="user-plus" wire:navigate href="{{ route('customers.create', $teamParam) }}">
                            <div class="flex-1 text-left">
                                <p class="font-medium text-blue-700 dark:text-blue-300">{{ __('Add Customer') }}</p>
                                <p class="text-xs text-blue-500 dark:text-blue-400">{{ __('Register a new client') }}</p>
                            </div>
                        </flux:button>
                        <flux:button variant="outline" class="w-full justify-start gap-3" icon="truck" wire:navigate href="{{ route('vehicles.create', $teamParam) }}">
                            <div class="flex-1 text-left">
                                <p class="font-medium text-blue-700 dark:text-blue-300">{{ __('Register Vehicle') }}</p>
                                <p class="text-xs text-blue-500 dark:text-blue-400">{{ __('Add a customer vehicle') }}</p>
                            </div>
                        </flux:button>
                        <flux:button variant="outline" class="w-full justify-start gap-3" icon="document-text" wire:navigate href="{{ route('work-orders.index', $teamParam) }}">
                            <div class="flex-1 text-left">
                                <p class="font-medium text-blue-700 dark:text-blue-300">{{ __('View Reports') }}</p>
                                <p class="text-xs text-blue-500 dark:text-blue-400">{{ __('Business analytics') }}</p>
                            </div>
                        </flux:button>
                    </div>
                </div>

                <!-- Upcoming Work Orders -->
                <div class="rounded-xl border border-blue-100 dark:border-blue-900 bg-white dark:bg-blue-950 p-4">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-blue-900 dark:text-blue-100">
                            {{ __('Upcoming Work Orders') }}
                        </h3>
                        <flux:button variant="ghost" size="sm" wire:navigate href="{{ route('work-orders.index', array_merge(['status' => 'booked'], $teamParam)) }}">
                            {{ __('View All') }}
                        </flux:button>
                    </div>
                    @if ($upcomingWorkOrders->isEmpty())
                        <div class="text-center py-8">
                            <flux:icon name="calendar" class="mx-auto h-10 w-10 text-blue-300 dark:text-blue-700" />
                            <p class="mt-2 text-blue-500 dark:text-blue-400">
                                {{ __('No upcoming work orders') }}
                            </p>
                        </div>
                    @else
                        <div class="space-y-3">
                            @foreach ($upcomingWorkOrders as $workOrder)
                                <div class="flex items-start gap-3 p-3 rounded-lg bg-blue-50 dark:bg-blue-900/30">
                                    <div class="flex-shrink-0 w-12 h-12 rounded-lg bg-blue-100 dark:bg-blue-800 flex items-center justify-center">
                                        <flux:icon name="clipboard-list" class="h-6 w-6 text-blue-600 dark:text-blue-400" />
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="font-medium text-blue-900 dark:text-blue-100 truncate">
                                            {{ $workOrder->vehicle->customer->name ?? '—' }}
                                        </p>
                                        <p class="text-sm text-blue-600 dark:text-blue-400">
                                            {{ $workOrder->vehicle->make }} {{ $workOrder->vehicle->model }} ({{ $workOrder->vehicle->year }})
                                        </p>
                                        <p class="text-xs text-blue-500 dark:text-blue-500">
                                            {{ $workOrder->date_in->format('M d, Y') }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Team Info -->
                <div class="rounded-xl border border-blue-100 dark:border-blue-900 bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/30 dark:to-blue-800/30 p-4">
                    <h3 class="text-lg font-semibold text-blue-900 dark:text-blue-100 mb-3">
                        {{ __('Team Overview') }}
                    </h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="text-center">
                            <p class="text-3xl font-bold text-blue-700 dark:text-blue-300">{{ $teamMembersCount ?? 1 }}</p>
                            <p class="text-xs text-blue-600 dark:text-blue-400">{{ __('Members') }}</p>
                        </div>
                        <div class="text-center">
                            <p class="text-3xl font-bold text-blue-700 dark:text-blue-300">{{ $activeWorkOrdersCount ?? 0 }}</p>
                            <p class="text-xs text-blue-600 dark:text-blue-400">{{ __('Active Jobs') }}</p>
                        </div>
                    </div>
                    @if (auth()->user()->currentTeam)
                        <p class="mt-3 text-sm text-blue-600 dark:text-blue-400 text-center">
                            {{ auth()->user()->currentTeam->name }}
                        </p>
                    @endif
                </div>

                <!-- Top Services This Month -->
                @if ($topServices && $topServices->isNotEmpty())
                <div class="rounded-xl border border-blue-100 dark:border-blue-900 bg-white dark:bg-blue-950 p-4">
                    <h3 class="text-lg font-semibold text-blue-900 dark:text-blue-100 mb-3 flex items-center gap-2">
                        <flux:icon name="wrench" class="h-5 w-5" />
                        {{ __('Top Services') }}
                    </h3>
                    <div class="space-y-2">
                        @foreach ($topServices as $name => $data)
                            <div class="flex items-center justify-between p-2 rounded-lg bg-blue-50 dark:bg-blue-900/30">
                                <div class="flex-1 min-w-0">
                                    <p class="font-medium text-blue-900 dark:text-blue-100 truncate">{{ $name }}</p>
                                    <p class="text-xs text-blue-500 dark:text-blue-400">{{ $data['count'] }} jobs • UGX {{ number_format($data['revenue'], 0) }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-green-700 dark:text-green-300">UGX {{ number_format($data['profit'], 0) }}</p>
                                    <p class="text-xs text-green-500 dark:text-green-400">{{ $data['revenue'] > 0 ? round(($data['profit'] / $data['revenue']) * 100) : 0 }}% margin</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Top Parts This Month -->
                @if ($topParts && $topParts->isNotEmpty())
                <div class="rounded-xl border border-blue-100 dark:border-blue-900 bg-white dark:bg-blue-950 p-4">
                    <h3 class="text-lg font-semibold text-blue-900 dark:text-blue-100 mb-3 flex items-center gap-2">
                        <flux:icon name="cube" class="h-5 w-5" />
                        {{ __('Top Parts') }}
                    </h3>
                    <div class="space-y-2">
                        @foreach ($topParts as $name => $data)
                            <div class="flex items-center justify-between p-2 rounded-lg bg-blue-50 dark:bg-blue-900/30">
                                <div class="flex-1 min-w-0">
                                    <p class="font-medium text-blue-900 dark:text-blue-100 truncate">{{ $name }}</p>
                                    <p class="text-xs text-blue-500 dark:text-blue-400">{{ $data['count'] }} sold • UGX {{ number_format($data['revenue'], 0) }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-green-700 dark:text-green-300">UGX {{ number_format($data['profit'], 0) }}</p>
                                    <p class="text-xs text-green-500 dark:text-green-400">{{ $data['revenue'] > 0 ? round(($data['profit'] / $data['revenue']) * 100) : 0 }}% margin</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</x-layouts::app>