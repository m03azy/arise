<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Daily Transaction Summary') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-center mb-8">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ __('Financial Overview') }}</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Consolidated daily report of all financial movements.') }}</p>
                        </div>
                    </div>

                    <div class="overflow-x-auto no-scrollbar">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700">
                                    <th class="px-6 py-4 text-xs font-bold uppercase text-gray-500 dark:text-gray-400">{{ __('Date') }}</th>
                                    <th class="px-6 py-4 text-xs font-bold uppercase text-gray-500 dark:text-gray-400 text-center">{{ __('Total Transactions') }}</th>
                                    <th class="px-6 py-4 text-xs font-bold uppercase text-gray-500 dark:text-gray-400 text-right">{{ __('Total Income (TZS)') }}</th>
                                    <th class="px-6 py-4 text-xs font-bold uppercase text-gray-500 dark:text-gray-400 text-right">{{ __('Total Expenses (TZS)') }}</th>
                                    <th class="px-6 py-4 text-xs font-bold uppercase text-gray-500 dark:text-gray-400 text-right">{{ __('Net Flow (TZS)') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($summary as $day)
                                    @php
                                        $netFlow = $day->total_income - $day->total_expenses;
                                    @endphp
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-750 transition-colors">
                                        <td class="px-6 py-4 text-sm font-semibold">
                                            {{ \Carbon\Carbon::parse($day->date)->format('D, d M Y') }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-center">
                                            <span class="inline-flex items-center justify-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                                                {{ $day->total_transactions }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-right text-green-600 font-medium">
                                            {{ number_format($day->total_income) }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-right text-blue-600 font-medium">
                                            {{ number_format($day->total_expenses) }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-right font-bold {{ $netFlow >= 0 ? 'text-green-700' : 'text-red-600' }}">
                                            {{ $netFlow > 0 ? '+' : '' }}{{ number_format($netFlow) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                            <p class="text-base font-medium">{{ __('No data available for the summary.') }}</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
                        {{ $summary->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
