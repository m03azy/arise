<x-app-layout>
    <div class="space-y-6">
        <!-- Header -->
        <div class="animate-fade-in">
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white font-display tracking-tight">{{ __('Pending Loan Requests') }}</h1>
            <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">{{ __('Review and approve loan applications from members') }}</p>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="p-4 bg-emerald-500/10 border-l-4 border-emerald-500 rounded-xl animate-slide-up flex items-center">
                <svg class="w-5 h-5 text-emerald-500 mr-2 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <p class="text-emerald-700 dark:text-emerald-300 font-medium text-sm">{{ session('success') }}</p>
            </div>
        @endif

        @if(session('error'))
            <div class="p-4 bg-rose-500/10 border-l-4 border-rose-500 rounded-xl animate-slide-up flex items-center">
                <svg class="w-5 h-5 text-rose-500 mr-2 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                </svg>
                <p class="text-rose-700 dark:text-rose-300 font-medium text-sm">{{ session('error') }}</p>
            </div>
        @endif

        <!-- Pending Loans -->
        <div class="space-y-4">
            @forelse($loans as $index => $loan)
                <div class="bg-white dark:bg-[#121826] rounded-2xl shadow-xs border border-gray-200/80 dark:border-white/5 p-6 animate-slide-up hover:shadow-md transition-all duration-300" style="animation-delay: {{ $index * 0.05 }}s;">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <!-- Member & Loan Info -->
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="h-11 w-11 bg-amber-400/20 text-amber-600 dark:text-amber-400 rounded-xl flex items-center justify-center font-bold text-sm">
                                    {{ substr($loan->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <h3 class="text-base font-bold text-gray-900 dark:text-white">{{ $loan->user->name }}</h3>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $loan->user->email }}</p>
                                </div>
                            </div>
                            
                            <div class="pl-14 space-y-1">
                                <div class="flex items-center gap-2">
                                    <span class="text-lg font-bold text-gray-900 dark:text-white">TZS {{ number_format($loan->amount) }}</span>
                                    <span class="text-xs font-mono text-gray-400">#{{ $loan->id }}</span>
                                </div>
                                <p class="text-xs text-gray-600 dark:text-gray-300"><span class="font-bold text-gray-500 dark:text-gray-400">{{ __('Purpose') }}:</span> {{ $loan->purpose }}</p>
                                <p class="text-[11px] text-gray-400">{{ __('Date') }}: {{ $loan->created_at->format('M d, Y') }}</p>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            <!-- View Details -->
                            <a href="{{ route('loans.show', $loan) }}" class="px-4 py-2 bg-gray-100 dark:bg-white/[0.05] hover:bg-gray-200 dark:hover:bg-white/[0.1] text-gray-900 dark:text-gray-200 font-semibold rounded-xl transition-all text-xs">
                                {{ __('View Details') }}
                            </a>
                            
                            <!-- Approve -->
                            <form method="POST" action="{{ route('loans.confirm', $loan) }}" class="inline" onsubmit="return confirm('Are you sure you want to approve this loan request?');">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="action" value="approve">
                                <button type="submit" class="px-4 py-2 bg-emerald-500 hover:bg-emerald-600 text-white font-bold rounded-xl transition-all shadow-xs text-xs flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span>{{ __('Approve') }}</span>
                                </button>
                            </form>
                            
                            <!-- Reject -->
                            <form method="POST" action="{{ route('loans.confirm', $loan) }}" class="inline" onsubmit="return confirm('Are you sure you want to reject this loan request?');">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="action" value="reject">
                                <button type="submit" class="px-4 py-2 bg-rose-500 hover:bg-rose-600 text-white font-bold rounded-xl transition-all shadow-xs text-xs flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span>{{ __('Reject') }}</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white dark:bg-[#121826] rounded-2xl shadow-xs border border-gray-200/80 dark:border-white/5 p-12 text-center animate-fade-in">
                    <svg class="w-12 h-12 text-gray-300 dark:text-gray-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <h3 class="text-base font-bold text-gray-900 dark:text-white mb-1">{{ __('No pending loan requests') }}</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('All loan requests have been reviewed.') }}</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
