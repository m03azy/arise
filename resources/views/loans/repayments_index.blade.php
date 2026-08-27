<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Loan Repayments') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header Section -->
            <div class="mb-8 animate-fade-in flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <!-- Header Section -->
            <div class="mb-8 animate-fade-in flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 font-display">{{ __('Repayments Log') }}</h1>
                    <p class="text-gray-600 mt-1">
                        @if(auth()->user()->role === 'user')
                            {{ __('Track all loan payments made') }}
                        @else
                            {{ __('Consolidated log of member loan repayments across the organization') }}
                        @endif
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('loans.index') }}" class="inline-flex items-center px-4 py-2.5 bg-white border border-gray-300 text-gray-700 font-semibold rounded-xl hover:bg-gray-50 transition-colors shadow-sm text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 15l-3-3m0 0l3-3m-3 3h8M3 12a9 9 0 1118 0 9 9 0 0118 0z"></path>
                        </svg>
                        {{ __('Back to Loans List') }}
                    </a>
                </div>
            </div>

            <!-- Success/Error Feedback -->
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

            <!-- Search & Filters -->
            <div class="bg-white rounded-2xl shadow-soft p-6 mb-8 border border-gray-100 animate-slide-up">
                <form method="GET" action="{{ route('loan-repayments.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <!-- Search -->
                    <div class="sm:col-span-2">
                        <label for="search" class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">{{ __('Search') }}</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                            <input type="text" 
                                   id="search" 
                                   name="search" 
                                   value="{{ request('search') }}" 
                                   placeholder="{{ __('Search') }}..."
                                   class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 text-sm transition-colors">
                        </div>
                    </div>

                    <!-- Payment Method Filter -->
                    <div>
                        <label for="payment_method" class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">{{ __('Payment Method') }}</label>
                        <div class="flex gap-2">
                            <select id="payment_method" 
                                    name="payment_method" 
                                    class="w-full py-2.5 px-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 text-sm transition-colors">
                                <option value="">{{ __('All Payment Methods') }}</option>
                                <option value="mpesa" {{ request('payment_method') === 'mpesa' ? 'selected' : '' }}>M-Pesa</option>
                                <option value="mobile_money" {{ request('payment_method') === 'mobile_money' ? 'selected' : '' }}>{{ __('Mobile Money') }}</option>
                                <option value="bank_transfer" {{ request('payment_method') === 'bank_transfer' ? 'selected' : '' }}>{{ __('Bank Transfer') }}</option>
                                <option value="cash" {{ request('payment_method') === 'cash' ? 'selected' : '' }}>{{ __('Cash') }}</option>
                            </select>
                            <button type="submit" class="px-4 py-2.5 bg-gray-900 hover:bg-gray-800 text-white text-sm font-semibold rounded-xl transition-colors">
                                {{ __('Filter') }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Repayments Table -->
            <div class="bg-white rounded-2xl shadow-soft border border-gray-100 overflow-hidden animate-slide-up" style="animation-delay: 0.1s;">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/75 border-b border-gray-100 text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                <th class="py-4 px-6">{{ __('Date') }}</th>
                                <th class="py-4 px-6">{{ __('Members') }}</th>
                                <th class="py-4 px-6">{{ __('Reference') }}</th>
                                <th class="py-4 px-6 text-right">{{ __('Amount (TZS)') }}</th>
                                <th class="py-4 px-6">{{ __('Payment Method') }}</th>
                                <th class="py-4 px-6">{{ __('Reference / Receipt Number') }}</th>
                                <th class="py-4 px-6">{{ __('Recorded By') }}</th>
                                <th class="py-4 px-6 text-right">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            @forelse($repayments as $repayment)
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="py-4 px-6 font-medium text-gray-900 whitespace-nowrap">
                                    {{ $repayment->payment_date->format('M d, Y') }}
                                </td>
                                <td class="py-4 px-6">
                                    <div class="font-semibold text-gray-900">{{ $repayment->user->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $repayment->user->email }}</div>
                                </td>
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <a href="{{ route('loans.show', $repayment->loan) }}" class="inline-flex items-center text-purple-600 hover:text-purple-800 font-semibold text-xs">
                                        Loan #{{ $repayment->loan_id }}
                                        <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                        </svg>
                                    </a>
                                </td>
                                <td class="py-4 px-6 text-right font-bold text-emerald-700 whitespace-nowrap">
                                    TZS {{ number_format($repayment->amount, 0) }}
                                </td>
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-800">
                                        {{ $repayment->payment_method_name }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-gray-600 font-mono text-xs whitespace-nowrap">
                                    {{ $repayment->reference_number ?? '—' }}
                                </td>
                                <td class="py-4 px-6 text-gray-600 text-xs whitespace-nowrap">
                                    {{ $repayment->recorder->name ?? 'System' }}
                                </td>
                                <td class="py-4 px-6 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('loans.show', $repayment->loan) }}" class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-xs font-medium transition-colors">
                                            View Loan
                                        </a>

                                        @if(in_array(auth()->user()->role, ['admin', 'top-leader', 'treasurer']))
                                        <form method="POST" action="{{ route('loan-repayments.destroy', $repayment) }}" onsubmit="return confirm('Are you sure you want to delete this repayment record?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-red-500 hover:text-red-700 hover:bg-red-50 rounded-lg transition-colors" title="Delete Repayment">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="py-12 text-center text-gray-500">
                                    <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                    </svg>
                                    <p class="text-base font-semibold text-gray-700">No loan repayments recorded yet</p>
                                    <p class="text-sm text-gray-500 mt-1">Repayments made on disbursed loans will appear here.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($repayments->hasPages())
                <div class="p-6 border-t border-gray-100">
                    {{ $repayments->withQueryString()->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
