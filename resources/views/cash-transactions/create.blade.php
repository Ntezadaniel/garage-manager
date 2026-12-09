<x-layouts::app :title="__('Add Cash Transaction')">

    <?php $currentTeam = auth()->user()->currentTeam; $teamParam = $currentTeam ? ['current_team' => $currentTeam->slug] : []; ?>

    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-6">
            <a href="{{ route('cash-transactions.index', $teamParam) }}"
               class="inline-flex items-center gap-2 text-sm text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white">
                <flux:icon name="arrow-left" class="w-4 h-4" />
                {{ __('Back to Transactions') }}
            </a>
            <h1 class="text-2xl font-bold text-blue-900 dark:text-blue-100 mt-2">{{ __('Add Cash Transaction') }}</h1>
        </div>

        <form method="POST" action="{{ route('cash-transactions.store', $teamParam) }}" class="space-y-6">
            @csrf

            {{-- Type --}}
            <div>
                <label for="type" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">{{ __('Transaction Type') }} <span class="text-red-500">*</span></label>
                <select name="type" id="type" required
                        class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">{{ __('Select type') }}</option>
                    <option value="income" {{ old('type') === 'income' ? 'selected' : '' }}>{{ __('Income (Money In)') }}</option>
                    <option value="expense" {{ old('type') === 'expense' ? 'selected' : '' }}>{{ __('Expense (Money Out)') }}</option>
                </select>
                @error('type')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Category --}}
            <div>
                <label for="category" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">{{ __('Category') }} <span class="text-red-500">*</span></label>
                <select name="category" id="category" required
                        class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">{{ __('Select category') }}</option>
                    <optgroup label="{{ __('Income Categories') }}">
                        <option value="service_revenue" {{ old('category') === 'service_revenue' ? 'selected' : '' }}>{{ __('Service Revenue') }}</option>
                        <option value="other_income" {{ old('category') === 'other_income' ? 'selected' : '' }}>{{ __('Other Income') }}</option>
                    </optgroup>
                    <optgroup label="{{ __('Expense Categories') }}">
                        <option value="parts_purchase" {{ old('category') === 'parts_purchase' ? 'selected' : '' }}>{{ __('Parts Purchase') }}</option>
                        <option value="rent" {{ old('category') === 'rent' ? 'selected' : '' }}>{{ __('Rent') }}</option>
                        <option value="utilities" {{ old('category') === 'utilities' ? 'selected' : '' }}>{{ __('Utilities') }}</option>
                        <option value="salaries" {{ old('category') === 'salaries' ? 'selected' : '' }}>{{ __('Salaries') }}</option>
                        <option value="fuel" {{ old('category') === 'fuel' ? 'selected' : '' }}>{{ __('Fuel') }}</option>
                        <option value="tools_equipment" {{ old('category') === 'tools_equipment' ? 'selected' : '' }}>{{ __('Tools & Equipment') }}</option>
                        <option value="insurance" {{ old('category') === 'insurance' ? 'selected' : '' }}>{{ __('Insurance') }}</option>
                        <option value="marketing" {{ old('category') === 'marketing' ? 'selected' : '' }}>{{ __('Marketing') }}</option>
                        <option value="other_expense" {{ old('category') === 'other_expense' ? 'selected' : '' }}>{{ __('Other Expense') }}</option>
                    </optgroup>
                </select>
                @error('category')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Description --}}
            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">{{ __('Description') }} <span class="text-red-500">*</span></label>
                <input type="text" name="description" id="description" required
                       value="{{ old('description') }}"
                       placeholder="{{ __('e.g., Brake pads purchase, Rent for Dec 2024') }}"
                       class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Amount --}}
            <div>
                <label for="amount" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">{{ __('Amount (UGX)') }} <span class="text-red-500">*</span></label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-500">UGX</span>
                    <input type="number" name="amount" id="amount" required min="1" step="1"
                           value="{{ old('amount') }}"
                           placeholder="0"
                           class="w-full pl-10 pr-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                @error('amount')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Transaction Date --}}
            <div>
                <label for="transaction_date" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">{{ __('Transaction Date') }} <span class="text-red-500">*</span></label>
                <input type="date" name="transaction_date" id="transaction_date" required
                       value="{{ old('transaction_date', now()->format('Y-m-d')) }}"
                       class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                @error('transaction_date')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Work Order (Optional) --}}
            <div>
                <label for="work_order_id" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">{{ __('Link to Work Order (Optional)') }}</label>
                <select name="work_order_id" id="work_order_id"
                        class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">{{ __('— No work order —') }}</option>
                    @foreach ($workOrders as $workOrder)
                        <option value="{{ $workOrder->id }}" {{ old('work_order_id') == $workOrder->id ? 'selected' : '' }}>
                            #{{ $workOrder->id }} - {{ $workOrder->vehicle?->customer?->name ?? '—' }} - {{ $workOrder->vehicle->make }} {{ $workOrder->vehicle->model }} ({{ $workOrder->vehicle->year }})
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Notes --}}
            <div>
                <label for="notes" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">{{ __('Notes (Optional)') }}</label>
                <textarea name="notes" id="notes" rows="3"
                          class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                          placeholder="{{ __('Any additional details...') }}">{{ old('notes') }}</textarea>
            </div>

            {{-- Actions --}}
            <div class="flex gap-3 pt-4 border-t border-slate-200 dark:border-slate-700">
                <flux:button variant="primary" class="flex-1" type="submit">
                    {{ __('Save Transaction') }}
                </flux:button>
                <a href="{{ route('cash-transactions.index', $teamParam) }}"
                   class="flex-1 px-4 py-3 bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-900 dark:text-white font-medium rounded-lg text-center transition-colors">
                    {{ __('Cancel') }}
                </a>
            </div>
        </form>
    </div>
</x-layouts::app>