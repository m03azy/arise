<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Loan Requests') }}
        </h2>
        <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-1">
            <!-- Header -->
            <div class="mb-8 animate-fade-in">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h1 class="text-3xl font-bold text-crextio-text font-display">{{ __('My Loans') }}</h1>
                        <p class="text-gray-600 mt-1">{{ __('Track your loan applications, disbursements, and repayments') }}</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('loan-repayments.index') }}" class="inline-flex items-center px-4 py-3 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-semibold rounded-lg transition-all duration-200 shadow-sm text-sm">
                            <svg class="w-4 h-4 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                            {{ __('Repayments Log') }}
                        </a>
                        <a href="{{ route('loans.create') }}" class="inline-flex items-center px-5 py-3 bg-crextio-accent hover:bg-yellow-500 text-gray-900 font-bold rounded-lg transition-all duration-300 shadow-soft hover:shadow-md text-sm">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            {{ __('Request Loan') }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg animate-slide-up">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <p class="text-green-700 font-medium">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            <!-- Loans Grid -->
            @forelse($loans as $index => $loan)
                <div class="bg-white rounded-xl shadow-soft p-6 mb-6 animate-slide-up hover:shadow-md transition-all duration-300 border border-gray-100" style="animation-delay: {{ $index * 0.1 }}s;">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                        <!-- Loan Info -->
                        <div class="flex-1">
                            <div class="flex items-center mb-2">
                                <div class="p-2.5 bg-purple-100 rounded-xl mr-3.5">
                                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                    </svg>
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h3 class="text-xl font-bold text-gray-900">TZS {{ number_format($loan->amount) }}</h3>
                                        <span class="text-xs text-gray-400 font-mono">#{{ $loan->id }}</span>
                                    </div>
                                    <p class="text-sm text-gray-500">{{ $loan->purpose }}</p>
                                </div>
                            </div>
                            
                            <div class="flex flex-wrap gap-2.5 mt-4">
                                <!-- Status Badge -->
                                <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $loan->getStatusBadgeColor() }}">
                                    {{ $loan->getStatusText() }}
                                </span>
                                
                                <!-- Requested Date -->
                                <span class="px-3 py-1 text-xs font-medium bg-gray-100 text-gray-700 rounded-full">
                                    {{ __('Date') }}: {{ $loan->created_at->format('M d, Y') }}
                                </span>
                                
                                <!-- Disbursed / Repayment Badges -->
                                @if($loan->isPaid())
                                    <span class="px-3 py-1 text-xs font-medium bg-blue-100 text-blue-700 rounded-full">
                                        {{ __('Disbursed') }}: TZS {{ number_format($loan->disbursed_amount, 0) }}
                                    </span>
                                    <span class="px-3 py-1 text-xs font-semibold bg-emerald-100 text-emerald-800 rounded-full">
                                        {{ __('Paid') }}: TZS {{ number_format($loan->total_paid, 0) }} ({{ $loan->repayment_progress_percentage }}%)
                                    </span>
                                    @if(!$loan->isFullyRepaid())
                                    <span class="px-3 py-1 text-xs font-semibold bg-indigo-100 text-indigo-800 rounded-full">
                                        {{ __('Balance') }}: TZS {{ number_format($loan->remaining_balance, 0) }}
                                    </span>
                                    @endif
                                @endif
                            </div>
                        </div>

                        <!-- Progress Bar for Disbursed Loans -->
                        @if($loan->isPaid())
                        <div class="w-full lg:w-48">
                            <div class="flex justify-between text-xs text-gray-600 font-semibold mb-1">
                                <span>{{ __('Repayment Progress') }}</span>
                                <span>{{ $loan->repayment_progress_percentage }}%</span>
                            </div>
                            <div class="w-full h-2.5 bg-gray-100 rounded-full overflow-hidden">
                                <div class="h-full bg-emerald-500 rounded-full" style="width: {{ $loan->repayment_progress_percentage }}%"></div>
                            </div>
                            <p class="text-xs text-gray-500 mt-1 text-right">TZS {{ number_format($loan->remaining_balance, 0) }} {{ __('Remaining Balance') }}</p>
                        </div>
                        @endif

                        <!-- Actions -->
                        <div class="flex items-center gap-3 shrink-0">
                            @if($loan->isPaid() && !$loan->isFullyRepaid())
                            <a href="{{ route('loans.repay', $loan) }}" class="inline-flex items-center px-4 py-2.5 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-bold rounded-xl shadow-sm hover:shadow text-xs transition-all duration-200">
                                <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                {{ __('Repay') }}
                            </a>
                            @endif

                            <!-- View Details Button -->
                            <a href="{{ route('loans.show', $loan) }}" class="inline-flex items-center px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-900 font-semibold rounded-xl transition-all duration-200 text-xs">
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
                <div class="bg-white rounded-xl shadow-soft p-12 text-center animate-fade-in">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ __('No loan applications') }}</h3>
                    <p class="text-gray-500 mb-6">{{ __("You haven't submitted any loan requests.") }}</p>
                    <a href="{{ route('loans.create') }}" class="inline-flex items-center px-6 py-3 bg-crextio-accent hover:bg-yellow-500 text-gray-900 font-medium rounded-lg transition-all duration-300 shadow-soft hover:shadow-md">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        {{ __('Request Loan') }}
                    </a>
                </div>
            @endforelse
        </div>
    </div>
    </x-slot>
</x-app-layout>
