<x-layouts::app :title="__('Cash Transaction Details')">

    <?php $currentTeam = auth()->user()->currentTeam; $teamParam = $currentTeam ? ['current_team' => $currentTeam->slug] : []; ?>

    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('cash-transactions.index', $teamParam) }}"
                   class="inline-flex items-center gap-2 text-sm text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white mb-2">
                    <flux:icon name="arrow-left" class="w-4 h-4" />
                    {{ __('Back to Transactions') }}
                </a>
                <h1 class="text-2xl font-bold text-blue-900 dark:text-blue-100">{{ __('Transaction Details') }}</h1>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('cash-transactions.edit', array_merge(['cashTransaction' => $cashTransaction], $teamParam)) }}"
                   class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors">
                    <flux:icon name="pencil" class="w-4 h-4 mr-2" />
                    {{ __('Edit') }}
                </a>
                <form action="{{ route('cash-transactions.destroy', array_merge(['cashTransaction' => $cashTransaction], $teamParam)) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            onclick="return confirm('{{ __('Are you sure you want to delete this transaction?') }}')"
                            class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors">
                        <flux:icon name="trash" class="w-4 h-4 mr-2" />
                        {{ __('Delete') }}
                    </button>
                </form>
            </div>
        </div>

    <flux:card class="overflow-hidden">
        <div class="p-6 border-b border-slate-200 dark:border-slate-700">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-slate-500 dark:text-slate-400">{{ __('Type') }}</span>
                <flux:badge :variant="$cashTransaction->isIncome() ? 'success' : 'danger'">
                    {{ ucfirst($cashTransaction->type) }}
                </flux:badge>
            </div>
        </div>

        <div class="p-6 border-b border-slate-200 dark:border-slate-700">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-slate-500 dark:text-slate-400">{{ __('Category') }}</span>
                <span class="text-sm text-slate-900 dark:text-white capitalize">{{ str_replace('_', ' ', $cashTransaction->category) }}</span>
            </div>
        </div>

        <div class="p-6 border-b border-slate-200 dark:border-slate-700">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-slate-500 dark:text-slate-400">{{ __('Description') }}</span>
                <span class="text-sm text-slate-900 dark:text-white">{{ $cashTransaction->description }}</span>
            </div>
        </div>

        <div class="p-6 border-b border-slate-200 dark:border-slate-700">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-slate-500 dark:text-slate-400">{{ __('Amount') }}</span>
                <span class="text-xl font-bold {{ $cashTransaction->isIncome() ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600 dark:text-red-400' }}">
                    {{ $cashTransaction->isIncome() ? '+' : '-' }}UGX {{ number_format($cashTransaction->amount) }}
                </span>
            </div>
        </div>

        <div class="p-6 border-b border-slate-200 dark:border-slate-700">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-slate-500 dark:text-slate-400">{{ __('Transaction Date') }}</span>
                <span class="text-sm text-slate-900 dark:text-white">{{ $cashTransaction->transaction_date->format('M d, Y') }}</span>
            </div>
        </div>

        @if ($cashTransaction->workOrder)
        <div class="p-6 border-b border-slate-200 dark:border-slate-700">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-slate-500 dark:text-slate-400">{{ __('Linked Work Order') }}</span>
                <a href="{{ route('work-orders.show', array_merge(['work_order' => $cashTransaction->workOrder], $teamParam)) }}"
                   class="text-sm text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 underline">
                    #{{ $cashTransaction->workOrder->id }} - {{ $cashTransaction->workOrder->customer->name }}
                </a>
            </div>
        </div>
        @endif

        @if ($cashTransaction->notes)
        <div class="p-6 border-b border-slate-200 dark:border-slate-700">
            <div class="flex flex-col gap-1">
                <span class="text-sm font-medium text-slate-500 dark:text-slate-400">{{ __('Notes') }}</span>
                <span class="text-sm text-slate-900 dark:text-white whitespace-pre-wrap">{{ $cashTransaction->notes }}</span>
            </div>
        </div>
        @endif

        <div class="p-6 border-b border-slate-200 dark:border-slate-700">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-slate-500 dark:text-slate-400">{{ __('Recorded By') }}</span>
                <span class="text-sm text-slate-900 dark:text-white">{{ $cashTransaction->user->name }}</span>
            </div>
        </div>

        <div class="p-6">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-slate-500 dark:text-slate-400">{{ __('Recorded On') }}</span>
                <span class="text-sm text-slate-900 dark:text-white">{{ $cashTransaction->created_at->format('M d, Y H:i') }}</span>
            </div>
        </div>
    </flux:card>
</div>
</x-layouts::app>