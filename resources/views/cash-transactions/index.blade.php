<x-layouts::app :title="__('Cash Transactions')">

    <?php $currentTeam = auth()->user()->currentTeam; $teamParam = $currentTeam ? ['current_team' => $currentTeam->slug] : []; ?>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-bold text-blue-900 dark:text-blue-100">{{ __('Cash Transactions') }}</h1>
                <p class="mt-1 text-blue-600 dark:text-blue-400">
                    Track all cash inflows and outflows for {{ $team->name }}
                </p>
            </div>
            <a href="{{ route('cash-transactions.create', $teamParam) }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors">
                <flux:icon name="plus" class="w-5 h-5" />
                {{ __('Add Transaction') }}
            </a>
        </div>

        {{-- Summary Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
            <flux:card class="p-6 bg-gradient-to-r from-emerald-50 to-green-50 dark:from-emerald-900/30 dark:to-green-900/30 border border-emerald-200 dark:border-emerald-800">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-emerald-700 dark:text-emerald-300">{{ __('Total Income') }}</p>
                        <p class="text-2xl font-bold text-emerald-600 dark:text-emerald-400 mt-1">
                            UGX {{ number_format($income) }}
                        </p>
                    </div>
                    <div class="w-12 h-12 bg-emerald-100 dark:bg-emerald-900/30 rounded-xl flex items-center justify-center">
                        <flux:icon name="arrow-path" class="w-6 h-6 text-emerald-600 dark:text-emerald-400" />
                    </div>
                </div>
            </flux:card>

            <flux:card class="p-6 bg-gradient-to-r from-red-50 to-rose-50 dark:from-red-900/30 dark:to-rose-900/30 border border-red-200 dark:border-red-800">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-red-700 dark:text-red-300">{{ __('Total Expenses') }}</p>
                        <p class="text-2xl font-bold text-red-600 dark:text-red-400 mt-1">
                            UGX {{ number_format($expenses) }}
                        </p>
                    </div>
                    <div class="w-12 h-12 bg-red-100 dark:bg-red-900/30 rounded-xl flex items-center justify-center">
                        <flux:icon name="arrow-trending-down" class="w-6 h-6 text-red-600 dark:text-red-400" />
                    </div>
                </div>
            </flux:card>

            <flux:card class="p-6 {{ $netCash >= 0 ? 'bg-gradient-to-r from-emerald-50 to-green-50 dark:from-emerald-900/30 dark:to-green-900/30 border border-emerald-200 dark:border-emerald-800' : 'bg-gradient-to-r from-red-50 to-rose-50 dark:from-red-900/30 dark:to-rose-900/30 border border-red-200 dark:border-red-800' }}">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium {{ $netCash >= 0 ? 'text-emerald-700 dark:text-emerald-300' : 'text-red-700 dark:text-red-300' }}">{{ __('Net Cash Flow') }}</p>
                        <p class="text-2xl font-bold {{ $netCash >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600 dark:text-red-400' }} mt-1">
                            UGX {{ number_format($netCash) }}
                        </p>
                    </div>
                    <div class="w-12 h-12 {{ $netCash >= 0 ? 'bg-emerald-100 dark:bg-emerald-900/30' : 'bg-red-100 dark:bg-red-900/30' }} rounded-xl flex items-center justify-center">
                        <flux:icon name="{{ $netCash >= 0 ? 'arrow-trending-up' : 'arrow-trending-down' }}" class="w-6 h-6 {{ $netCash >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600 dark:text-red-400' }}" />
                    </div>
                </div>
            </flux:card>
        </div>

        {{-- Filters --}}
        <form method="GET" class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-4 mb-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                <div>
                    <label for="type" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">{{ __('Type') }}</label>
                    <select name="type" id="type" class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">{{ __('All Types') }}</option>
                        <option value="income" {{ request('type') === 'income' ? 'selected' : '' }}>{{ __('Income') }}</option>
                        <option value="expense" {{ request('type') === 'expense' ? 'selected' : '' }}>{{ __('Expense') }}</option>
                    </select>
                </div>
                <div>
                    <label for="category" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">{{ __('Category') }}</label>
                    <select name="category" id="category" class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">{{ __('All Categories') }}</option>
                        <option value="parts_purchase" {{ request('category') === 'parts_purchase' ? 'selected' : '' }}>{{ __('Parts Purchase') }}</option>
                        <option value="service_revenue" {{ request('category') === 'service_revenue' ? 'selected' : '' }}>{{ __('Service Revenue') }}</option>
                        <option value="rent" {{ request('category') === 'rent' ? 'selected' : '' }}>{{ __('Rent') }}</option>
                        <option value="utilities" {{ request('category') === 'utilities' ? 'selected' : '' }}>{{ __('Utilities') }}</option>
                        <option value="salaries" {{ request('category') === 'salaries' ? 'selected' : '' }}>{{ __('Salaries') }}</option>
                        <option value="fuel" {{ request('category') === 'fuel' ? 'selected' : '' }}>{{ __('Fuel') }}</option>
                        <option value="tools_equipment" {{ request('category') === 'tools_equipment' ? 'selected' : '' }}>{{ __('Tools & Equipment') }}</option>
                        <option value="insurance" {{ request('category') === 'insurance' ? 'selected' : '' }}>{{ __('Insurance') }}</option>
                        <option value="marketing" {{ request('category') === 'marketing' ? 'selected' : '' }}>{{ __('Marketing') }}</option>
                        <option value="other_income" {{ request('category') === 'other_income' ? 'selected' : '' }}>{{ __('Other Income') }}</option>
                        <option value="other_expense" {{ request('category') === 'other_expense' ? 'selected' : '' }}>{{ __('Other Expense') }}</option>
                    </select>
                </div>
                <div>
                    <label for="date_from" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">{{ __('From Date') }}</label>
                    <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}"
                           class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <div>
                    <label for="date_to" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">{{ __('To Date') }}</label>
                    <input type="date" name="date_to" id="date_to" value="{{ request('date_to') }}"
                           class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <div class="flex items-end">
                    <flux:button variant="primary" class="w-full">
                        {{ __('Filter') }}
                    </flux:button>
                </div>
            </div>
        </form>

        {{-- Transactions Table --}}
        <flux:card class="overflow-hidden">
            @if ($transactions->isEmpty())
                <div class="text-center py-12">
                    <flux:icon name="cube" class="mx-auto h-12 w-12 text-slate-400" />
                    <h3 class="mt-2 text-lg font-medium text-slate-900 dark:text-white">{{ __('No transactions found') }}</h3>
                    <p class="mt-1 text-slate-500 dark:text-slate-400">{{ __('Get started by recording your first cash transaction.') }}</p>
                    <a href="{{ route('cash-transactions.create', $teamParam) }}"
                       class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors">
                        <flux:icon name="plus" class="w-5 h-5" />
                        {{ __('Add Transaction') }}
                    </a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-slate-50 dark:bg-slate-900/50 border-b border-slate-200 dark:border-slate-700">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">{{ __('Date') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">{{ __('Type') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">{{ __('Category') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">{{ __('Description') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">{{ __('Amount (UGX)') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">{{ __('Work Order') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                            @foreach ($transactions as $transaction)
                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-900/50">
                                    <td class="px-4 py-3 text-sm text-slate-900 dark:text-white">
                                        {{ $transaction->transaction_date->format('M d, Y') }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <flux:badge :variant="$transaction->isIncome() ? 'success' : 'danger'">
                                            {{ ucfirst($transaction->type) }}
                                        </flux:badge>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-slate-600 dark:text-slate-400">
                                        {{ ucfirst(str_replace('_', ' ', $transaction->category)) }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-slate-900 dark:text-white max-w-xs truncate">
                                        {{ $transaction->description }}
                                    </td>
                                    <td class="px-4 py-3 text-sm font-medium text-right
                                        {{ $transaction->isIncome() ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600 dark:text-red-400' }}">
                                        {{ $transaction->isIncome() ? '+' : '-' }}UGX {{ number_format($transaction->amount) }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-slate-500 dark:text-slate-400">
                                        @if ($transaction->workOrder)
                                            <a href="{{ route('work-orders.show', array_merge(['work_order' => $transaction->workOrder], $teamParam)) }}"
                                               class="hover:text-blue-600 dark:hover:text-blue-400 underline">
                                                #{{ $transaction->workOrder->id }}
                                            </a>
                                        @else
                                            &mdash;
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('cash-transactions.edit', array_merge(['cashTransaction' => $transaction], $teamParam)) }}"
                                               class="text-sm text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300">
                                                {{ __('Edit') }}
                                            </a>
                                            <form action="{{ route('cash-transactions.destroy', array_merge(['cashTransaction' => $transaction], $teamParam)) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        onclick="return confirm('{{ __('Are you sure you want to delete this transaction?') }}')"
                                                        class="text-sm text-red-600 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300">
                                                    {{ __('Delete') }}
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="px-4 py-3 border-t border-slate-200 dark:border-slate-700">
                    {{ $transactions->links() }}
                </div>
            @endif
        </flux:card>
    </div>
</x-layouts::app>