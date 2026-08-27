<x-app-layout>
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 animate-fade-in">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white font-display tracking-tight">{{ __('Contributions') }}</h1>
                <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">Track and manage all member contributions</p>
            </div>
            
            @if(auth()->user()->role !== 'user')
            <a href="{{ route('contributions.create') }}" class="px-5 py-2.5 bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-300 hover:to-amber-400 text-gray-950 font-bold rounded-xl transition-all shadow-sm hover:shadow-md flex items-center gap-2 text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                <span>{{ __('Record Contribution') }}</span>
            </a>
            @endif
        </div>

        <!-- Search and Filter Section -->
        <div class="bg-white dark:bg-[#121826] rounded-2xl shadow-xs border border-gray-200/80 dark:border-white/5 p-5 animate-slide-up">
            <form method="GET" action="{{ route('contributions.index') }}" class="flex flex-col md:flex-row gap-3">
                <!-- Search Input -->
                <div class="flex-1 relative">
                    <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by member name..." 
                           class="w-full pl-10 pr-4 py-2.5 bg-gray-50 dark:bg-white/[0.03] border border-gray-200 dark:border-white/10 rounded-xl focus:ring-2 focus:ring-amber-400/20 focus:border-amber-400 text-sm text-gray-900 dark:text-white placeholder-gray-400 transition-all">
                </div>

                <!-- Payment Method Filter -->
                <div class="md:w-60">
                    <select name="payment_method" class="w-full px-3.5 py-2.5 bg-gray-50 dark:bg-white/[0.03] border border-gray-200 dark:border-white/10 rounded-xl focus:ring-2 focus:ring-amber-400/20 focus:border-amber-400 text-sm text-gray-700 dark:text-gray-200 transition-all">
                        <option value="">{{ __('All Payment Methods') }}</option>
                        <option value="cash" {{ request('payment_method') == 'cash' ? 'selected' : '' }}>{{ __('Cash') }}</option>
                        <option value="bank_transfer" {{ request('payment_method') == 'bank_transfer' ? 'selected' : '' }}>{{ __('Bank Transfer') }}</option>
                        <option value="mobile_money" {{ request('payment_method') == 'mobile_money' ? 'selected' : '' }}>{{ __('Mobile Money') }}</option>
                        <option value="Mpesa" {{ request('payment_method') == 'Mpesa' ? 'selected' : '' }}>M-Pesa</option>
                    </select>
                </div>

                <!-- Search Button -->
                <button type="submit" class="px-5 py-2.5 bg-gray-900 dark:bg-amber-400 hover:bg-gray-800 dark:hover:bg-amber-300 text-white dark:text-gray-950 font-bold rounded-xl transition-all shadow-xs text-sm">
                    {{ __('Search') }}
                </button>

                @if(request('search') || request('payment_method'))
                    <a href="{{ route('contributions.index') }}" class="px-4 py-2.5 bg-gray-100 dark:bg-white/[0.05] hover:bg-gray-200 dark:hover:bg-white/[0.1] text-gray-700 dark:text-gray-300 font-medium rounded-xl transition-all text-sm flex items-center justify-center">
                        {{ __('All') }}
                    </a>
                @endif
            </form>
        </div>

        <!-- Contributions Table -->
        <div class="bg-white dark:bg-[#121826] rounded-2xl shadow-xs border border-gray-200/80 dark:border-white/5 overflow-hidden animate-slide-up">
            @if($contributions->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50/80 dark:bg-white/[0.02] border-b border-gray-100 dark:border-white/5">
                            <tr>
                                <th class="px-6 py-3.5 text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">ID</th>
                                <th class="px-6 py-3.5 text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('Members') }}</th>
                                <th class="px-6 py-3.5 text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('Amount') }}</th>
                                <th class="px-6 py-3.5 text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('Type') }}</th>
                                <th class="px-6 py-3.5 text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('Date') }}</th>
                                <th class="px-6 py-3.5 text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('Payment Method') }}</th>
                                <th class="px-6 py-3.5 text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('Status') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                            @foreach($contributions as $contribution)
                            <tr class="hover:bg-gray-50/50 dark:hover:bg-white/[0.02] transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-500 dark:text-gray-400">
                                    #{{ $contribution->id }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div class="h-9 w-9 shrink-0 rounded-xl bg-amber-400/20 text-amber-600 dark:text-amber-400 font-bold flex items-center justify-center text-sm">
                                            {{ substr($contribution->member->name ?? 'N', 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="text-sm font-bold text-gray-900 dark:text-white">{{ $contribution->member->name ?? 'N/A' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm font-bold text-gray-900 dark:text-white">TZS {{ number_format($contribution->amount) }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2.5 py-1 text-xs font-bold rounded-lg {{ $contribution->contribution_type === 'share' ? 'bg-indigo-500/10 text-indigo-500 dark:text-indigo-400 border border-indigo-500/20' : 'bg-amber-500/10 text-amber-500 border border-amber-500/20' }}">
                                        {{ ucfirst($contribution->contribution_type ?? 'Social') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{ $contribution->created_at->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-3 py-1 inline-flex text-xs font-semibold rounded-full bg-gray-100 dark:bg-white/[0.05] text-gray-700 dark:text-gray-300">
                                        {{ ucfirst(str_replace('_', ' ', $contribution->payment_method)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $statusColors = [
                                            'completed' => 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20',
                                            'pending' => 'bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/20',
                                            'failed' => 'bg-rose-500/10 text-rose-600 dark:text-rose-400 border border-rose-500/20',
                                        ];
                                        $statusColor = $statusColors[$contribution->status ?? 'completed'] ?? 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20';
                                    @endphp
                                    <span class="px-3 py-1 inline-flex text-xs font-bold rounded-full {{ $statusColor }}">
                                        {{ ucfirst($contribution->status ?? 'Completed') }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="px-6 py-4 bg-gray-50/50 dark:bg-white/[0.02] border-t border-gray-100 dark:border-white/5">
                    {{ $contributions->links() }}
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-16">
                    <svg class="mx-auto h-12 w-12 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <h3 class="mt-3 text-base font-bold text-gray-900 dark:text-white">No contributions found</h3>
                    <p class="mt-1 text-sm text-gray-500">
                        @if(request('search') || request('payment_method'))
                            Try adjusting your search or filter criteria.
                        @else
                            Get started by recording a new contribution.
                        @endif
                    </p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
