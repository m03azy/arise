<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Make Loan Repayment') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Back Button -->
            <div class="mb-6 animate-fade-in">
                <a href="{{ route('loans.show', $loan) }}" class="inline-flex items-center text-gray-600 hover:text-gray-900 transition-colors font-medium text-sm">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    Back to Loan #{{ $loan->id }} Details
                </a>
            </div>

            <!-- Error Messages -->
            @if(session('error'))
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg animate-slide-up">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-red-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                        </svg>
                        <p class="text-red-700 font-medium">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg animate-slide-up">
                    <div class="flex flex-col">
                        <div class="flex items-center mb-2">
                            <svg class="w-5 h-5 text-red-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-red-700 font-semibold">Please correct the following errors:</span>
                        </div>
                        <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <!-- Loan Summary Card -->
            <div class="bg-white rounded-2xl shadow-soft p-6 mb-8 border border-gray-100 animate-slide-up">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-6 border-b border-gray-100 gap-4">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-purple-600 bg-purple-50 px-3 py-1 rounded-full">Loan Account #{{ $loan->id }}</span>
                        <h1 class="text-2xl font-bold text-gray-900 mt-2 font-display">Loan Repayment</h1>
                        <p class="text-sm text-gray-500 mt-0.5">Borrower: <span class="font-medium text-gray-800">{{ $loan->user->name }}</span> ({{ $loan->user->email }})</p>
                    </div>
                    <div class="text-right">
                        <span class="px-3.5 py-1.5 text-xs font-semibold rounded-full {{ $loan->getStatusBadgeColor() }}">
                            {{ $loan->getStatusText() }}
                        </span>
                    </div>
                </div>

                <!-- Financial Metrics Breakdown -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-6">
                    <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Disbursed</p>
                        <p class="text-xl font-bold text-gray-900 mt-1">TZS {{ number_format($loan->disbursed_amount, 0) }}</p>
                        <p class="text-xs text-gray-500 mt-0.5">{{ $loan->disbursed_at ? $loan->disbursed_at->format('M d, Y') : 'Disbursed' }}</p>
                    </div>

                    <div class="p-4 bg-emerald-50 rounded-xl border border-emerald-100">
                        <p class="text-xs font-medium text-emerald-700 uppercase tracking-wider">Total Repaid</p>
                        <p class="text-xl font-bold text-emerald-800 mt-1">TZS {{ number_format($loan->total_paid, 0) }}</p>
                        <p class="text-xs text-emerald-600 mt-0.5">{{ $loan->repayments->count() }} payment{{ $loan->repayments->count() === 1 ? '' : 's' }}</p>
                    </div>

                    <div class="p-4 bg-indigo-50 rounded-xl border border-indigo-100">
                        <p class="text-xs font-medium text-indigo-700 uppercase tracking-wider">Remaining Balance</p>
                        <p class="text-xl font-bold text-indigo-900 mt-1" id="remainingBalanceDisplay">TZS {{ number_format($loan->remaining_balance, 0) }}</p>
                        <p class="text-xs text-indigo-600 mt-0.5">{{ 100 - $loan->repayment_progress_percentage }}% outstanding</p>
                    </div>
                </div>

                <!-- Progress Bar -->
                <div class="mt-6">
                    <div class="flex justify-between items-center text-xs font-semibold text-gray-600 mb-1.5">
                        <span>Repayment Progress</span>
                        <span>{{ $loan->repayment_progress_percentage }}% Paid</span>
                    </div>
                    <div class="w-full h-3 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-emerald-500 to-teal-500 rounded-full transition-all duration-500" style="width: {{ $loan->repayment_progress_percentage }}%"></div>
                    </div>
                </div>

                @if($loan->unpaid_penalties > 0)
                <div class="mt-4 p-3.5 bg-amber-50 border border-amber-200 rounded-xl flex items-center justify-between text-xs">
                    <div class="flex items-center text-amber-800">
                        <svg class="w-4 h-4 mr-2 text-amber-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                        <span>This loan has <strong>TZS {{ number_format($loan->unpaid_penalties, 0) }}</strong> in accrued 24h overdue penalties ({{ $loan->penalties->where('status', 'pending')->count() }} day cycle(s)).</span>
                    </div>
                </div>
                @endif
            </div>

            <!-- Repayment Form Card -->
            <div class="bg-white rounded-2xl shadow-soft p-6 sm:p-8 border border-gray-100 animate-slide-up" style="animation-delay: 0.1s;">
                <div class="mb-6">
                    <h2 class="text-xl font-bold text-gray-900 font-display">Enter Repayment Details</h2>
                    <p class="text-sm text-gray-500 mt-1">Submit a full or partial loan installment.</p>
                </div>

                <form method="POST" action="{{ route('loans.repay.store', $loan) }}" id="repayForm" onsubmit="return confirm('Confirm recording this loan repayment?');">
                    @csrf

                    <!-- Quick Amount Buttons -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('Quick Amount Presets') }}</label>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                            <button type="button" onclick="setRepaymentAmount({{ $loan->remaining_balance }})" 
                                    class="px-3 py-2 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-semibold rounded-lg border border-indigo-200 transition-colors text-center">
                                {{ __('Fully Repaid') }} (100%)<br><span class="font-bold">TZS {{ number_format($loan->remaining_balance, 0) }}</span>
                            </button>

                            @if($loan->remaining_balance >= 2)
                            <button type="button" onclick="setRepaymentAmount({{ round($loan->remaining_balance * 0.5) }})" 
                                    class="px-3 py-2 bg-gray-50 hover:bg-gray-100 text-gray-700 text-xs font-semibold rounded-lg border border-gray-200 transition-colors text-center">
                                50%<br><span class="font-bold">TZS {{ number_format(round($loan->remaining_balance * 0.5), 0) }}</span>
                            </button>
                            @endif

                            @if($loan->remaining_balance >= 4)
                            <button type="button" onclick="setRepaymentAmount({{ round($loan->remaining_balance * 0.25) }})" 
                                    class="px-3 py-2 bg-gray-50 hover:bg-gray-100 text-gray-700 text-xs font-semibold rounded-lg border border-gray-200 transition-colors text-center">
                                25%<br><span class="font-bold">TZS {{ number_format(round($loan->remaining_balance * 0.25), 0) }}</span>
                            </button>
                            @endif

                            @if($loan->remaining_balance >= 10)
                            <button type="button" onclick="setRepaymentAmount({{ round($loan->remaining_balance * 0.10) }})" 
                                    class="px-3 py-2 bg-gray-50 hover:bg-gray-100 text-gray-700 text-xs font-semibold rounded-lg border border-gray-200 transition-colors text-center">
                                10%<br><span class="font-bold">TZS {{ number_format(round($loan->remaining_balance * 0.10), 0) }}</span>
                            </button>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <!-- Repayment Amount -->
                        <div>
                            <label for="amount" class="block text-sm font-semibold text-gray-700 mb-2">
                                {{ __('Repayment Amount') }} (TZS) <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400 text-sm font-medium">
                                    TZS
                                </div>
                                <input type="number" 
                                       id="amount" 
                                       name="amount" 
                                       step="0.01" 
                                       min="1" 
                                       max="{{ $loan->remaining_balance }}" 
                                       value="{{ old('amount', $loan->remaining_balance) }}" 
                                       required
                                       oninput="updateNewBalancePreview(this.value)"
                                       class="w-full pl-14 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 text-gray-900 font-semibold text-base transition-colors" 
                                       placeholder="{{ __('Amount') }}...">
                            </div>
                        </div>

                        <!-- Payment Date -->
                        <div>
                            <label for="payment_date" class="block text-sm font-semibold text-gray-700 mb-2">
                                {{ __('Repayment Date') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="date" 
                                   id="payment_date" 
                                   name="payment_date" 
                                   value="{{ old('payment_date', date('Y-m-d')) }}" 
                                   required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 text-gray-900 font-medium transition-colors">
                        </div>

                        <!-- Payment Method -->
                        <div>
                            <label for="payment_method" class="block text-sm font-semibold text-gray-700 mb-2">
                                {{ __('Payment Method') }} <span class="text-red-500">*</span>
                            </label>
                            <select id="payment_method" 
                                    name="payment_method" 
                                    required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 text-gray-900 font-medium transition-colors">
                                <option value="mpesa" {{ old('payment_method') === 'mpesa' ? 'selected' : '' }}>M-Pesa</option>
                                <option value="mobile_money" {{ old('payment_method') === 'mobile_money' ? 'selected' : '' }}>{{ __('Mobile Money') }}</option>
                                <option value="bank_transfer" {{ old('payment_method') === 'bank_transfer' ? 'selected' : '' }}>{{ __('Bank Transfer') }}</option>
                                <option value="cash" {{ old('payment_method') === 'cash' ? 'selected' : '' }}>{{ __('Cash') }}</option>
                            </select>
                        </div>

                        <!-- Reference / Receipt Number -->
                        <div>
                            <label for="reference_number" class="block text-sm font-semibold text-gray-700 mb-2">
                                {{ __('Reference / Receipt Number') }}
                            </label>
                            <input type="text" 
                                   id="reference_number" 
                                   name="reference_number" 
                                   value="{{ old('reference_number') }}" 
                                   placeholder="{{ __('Reference') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 text-gray-900 font-medium transition-colors">
                        </div>

                        <!-- Notes -->
                        <div class="md:col-span-2">
                            <label for="notes" class="block text-sm font-semibold text-gray-700 mb-2">
                                {{ __('Optional Notes / Remarks') }}
                            </label>
                            <textarea id="notes" 
                                      name="notes" 
                                      rows="3" 
                                      placeholder="{{ __('Optional Notes / Remarks') }}..."
                                      class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 text-gray-900 transition-colors">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    <!-- Live Calculation Preview Card -->
                    <div class="p-4 bg-gradient-to-r from-purple-50 to-indigo-50 border border-purple-100 rounded-xl mb-8 flex flex-col sm:flex-row items-center justify-between gap-3">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center text-purple-600 mr-3 shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-purple-700 font-semibold uppercase tracking-wider">{{ __('Remaining Balance') }}</p>
                                <p class="text-lg font-bold text-gray-900" id="projectedBalanceText">TZS 0</p>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row items-center gap-4">
                        <button type="submit" 
                                id="submitBtn"
                                class="w-full sm:flex-1 py-3.5 px-6 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-bold rounded-xl shadow-md hover:shadow-lg transition-all duration-200 text-center flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span id="btnText">{{ __('Confirm & Record Repayment') }}</span>
                        </button>
                        <a href="{{ route('loans.show', $loan) }}" class="w-full sm:w-auto py-3.5 px-6 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-xl text-center transition-colors">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const totalRemaining = {{ $loan->remaining_balance }};

        function setRepaymentAmount(val) {
            const amountInput = document.getElementById('amount');
            amountInput.value = val;
            updateNewBalancePreview(val);
        }

        function updateNewBalancePreview(amountVal) {
            const entered = parseFloat(amountVal) || 0;
            const projected = Math.max(0, totalRemaining - entered);
            const projectedDisplay = document.getElementById('projectedBalanceText');
            const projectedBadge = document.getElementById('projectedStatusBadge');
            const btnText = document.getElementById('btnText');

            projectedDisplay.innerText = 'TZS ' + projected.toLocaleString('en-US', {minimumFractionDigits: 0, maximumFractionDigits: 0});

            if (entered > 0) {
                btnText.innerText = 'Confirm & Record Repayment (TZS ' + entered.toLocaleString('en-US', {minimumFractionDigits: 0, maximumFractionDigits: 0}) + ')';
            } else {
                btnText.innerText = 'Confirm & Record Repayment';
            }

            if (projected <= 0.001 && entered > 0) {
                projectedBadge.className = 'text-xs font-semibold px-3 py-1.5 rounded-full bg-emerald-100 text-emerald-800';
                projectedBadge.innerText = '🎉 Loan Will Be Fully Repaid!';
            } else {
                projectedBadge.className = 'text-xs font-semibold px-3 py-1.5 rounded-full bg-amber-100 text-amber-800';
                projectedBadge.innerText = 'Partial Repayment';
            }
        }

        // Initialize preview on page load
        document.addEventListener('DOMContentLoaded', () => {
            const initialAmount = document.getElementById('amount').value;
            updateNewBalancePreview(initialAmount);
        });
    </script>
</x-app-layout>
