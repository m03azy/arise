<x-app-layout>
    <div class="space-y-6">
        <div class="animate-fade-in">
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white font-display tracking-tight">{{ __('Financial Reports') }}</h1>
            <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">{{ __('Generated detailed financial reports for your specified period.') }}</p>
        </div>

        <div class="bg-white dark:bg-[#121826] rounded-2xl shadow-xs border border-gray-200/80 dark:border-white/5 p-6 sm:p-8 animate-slide-up max-w-xl">
            <h3 class="text-base font-bold text-gray-900 dark:text-white mb-2">{{ __('Export PDF Report') }}</h3>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-6">Select a timeframe below to export and download complete audit statements.</p>
            
            <form method="GET" action="{{ route('reports.exportPdf') }}" target="_blank" class="space-y-4">
                <div>
                    <label for="period" class="block text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-gray-400 mb-1.5">{{ __('Select Report Period') }}</label>
                    <select name="period" id="period" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-[#1A2234] border border-gray-200 dark:border-white/10 rounded-xl text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-amber-400/20 focus:border-amber-400 transition-all" required>
                        <option value="day" class="bg-white dark:bg-[#1A2234] text-gray-900 dark:text-white">{{ __('Day') }}</option>
                        <option value="week" class="bg-white dark:bg-[#1A2234] text-gray-900 dark:text-white">{{ __('Week') }}</option>
                        <option value="month" selected class="bg-white dark:bg-[#1A2234] text-gray-900 dark:text-white">{{ __('Month') }}</option>
                        <option value="three_months" class="bg-white dark:bg-[#1A2234] text-gray-900 dark:text-white">{{ __('Three Months') }}</option>
                        <option value="six_months" class="bg-white dark:bg-[#1A2234] text-gray-900 dark:text-white">{{ __('Six Months') }}</option>
                        <option value="year" class="bg-white dark:bg-[#1A2234] text-gray-900 dark:text-white">{{ __('Year') }}</option>
                    </select>
                </div>
                
                <button type="submit" class="w-full px-5 py-2.5 bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-300 hover:to-amber-400 text-gray-950 font-bold rounded-xl transition-all shadow-xs text-sm flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    <span>{{ __('Export Report as PDF') }}</span>
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
