<x-app-layout>
    <div class="space-y-6">
        <!-- Header -->
        <div class="animate-fade-in">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white font-display tracking-tight">{{ __('My Loans') }}</h1>
                    <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">{{ __('Track your loan applications, disbursements, and repayments') }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('loan-repayments.index') }}" class="inline-flex items-center px-4 py-2.5 bg-white dark:bg-[#121826] border border-gray-200 dark:border-white/10 hover:bg-gray-50 dark:hover:bg-white/[0.04] text-gray-700 dark:text-gray-300 font-semibold rounded-xl transition-all shadow-xs text-xs">
                        <svg class="w-4 h-4 mr-2 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        {{ __('Repayments Log') }}
                    </a>
                    <a href="{{ route('loans.create') }}" class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-300 hover:to-amber-400 text-gray-950 font-bold rounded-xl transition-all shadow-xs text-xs">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
                        </svg>
                        {{ __('Request Loan') }}
                    </a>
                </div>
            </div>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-emerald-500/10 border-l-4 border-emerald-500 p-4 rounded-xl animate-slide-up">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-emerald-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <p class="text-emerald-700 dark:text-emerald-300 font-medium text-sm">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        <!-- Loans Grid -->
        <div class="space-y-4">
            @forelse($loans as $index => $loan)
                <div class="bg-white dark:bg-[#121826] rounded-2xl shadow-xs p-6 animate-slide-up hover:shadow-md transition-all duration-300 border border-gray-200/80 dark:border-white/5" style="animation-delay: {{ $index * 0.05 }}s;">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                        <!-- Loan Info -->
                        <div class="flex-1">
                            <div class="flex items-center mb-2">
                                <div class="p-2.5 bg-amber-400/15 rounded-xl mr-3.5 text-amber-500">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                    </svg>
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h3 class="text-xl font-bold text-gray-900 dark:text-white">TZS {{ number_format($loan->amount) }}</h3>
                                        <span class="text-xs text-gray-400 font-mono">#{{ $loan->id }}</span>
                                    </div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ $loan->created_at->format('M d, Y') }} &bull; {{ $loan->duration_months }} {{ __('Months') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Repayment Progress if applicable -->
                        @if($loan->isPaid())
                        <div class="w-full lg:w-48">
                            <div class="flex justify-between text-xs text-gray-500 mb-1">
                                <span>{{ __('Repaid') }}</span>
                                <span class="font-bold text-gray-900 dark:text-white">{{ number_format($loan->repayment_progress_percentage, 0) }}%</span>
                            </div>
                            <div class="w-full h-2 bg-gray-100 dark:bg-white/[0.06] rounded-full overflow-hidden">
                                <div class="h-full bg-emerald-500 rounded-full" style="width: {{ $loan->repayment_progress_percentage }}%"></div>
                            </div>
                            <p class="text-[11px] text-gray-500 dark:text-gray-400 mt-1 text-right">TZS {{ number_format($loan->remaining_balance, 0) }} {{ __('Remaining') }}</p>
                        </div>
                        @endif

                        <!-- Actions -->
                        <div class="flex items-center gap-3 shrink-0">
                            @if($loan->isPaid() && !$loan->isFullyRepaid())
                            <a href="{{ route('loans.repay', $loan) }}" class="inline-flex items-center px-4 py-2.5 bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white font-bold rounded-xl shadow-xs text-xs transition-all">
                                <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                {{ __('Repay') }}
                            </a>
                            @endif

                            <!-- View Details Button -->
                            <a href="{{ route('loans.show', $loan) }}" class="inline-flex items-center px-4 py-2.5 bg-gray-100 dark:bg-white/[0.05] hover:bg-gray-200 dark:hover:bg-white/[0.1] text-gray-900 dark:text-gray-200 font-semibold rounded-xl transition-all text-xs">
                                <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                {{ __('Details') }}
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white dark:bg-[#121826] rounded-2xl shadow-xs border border-gray-200/80 dark:border-white/5 p-12 text-center animate-fade-in">
                    <svg class="w-12 h-12 text-gray-300 dark:text-gray-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <h3 class="text-base font-bold text-gray-900 dark:text-white mb-1">{{ __('No loan applications') }}</h3>
                    <p class="text-sm text-gray-500 mb-5">{{ __("You haven't submitted any loan requests.") }}</p>
                    <a href="{{ route('loans.create') }}" class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-300 hover:to-amber-400 text-gray-950 font-bold rounded-xl transition-all shadow-xs text-xs">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
                        </svg>
                        {{ __('Request Loan') }}
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
