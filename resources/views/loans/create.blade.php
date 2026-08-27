<x-app-layout>
    <div class="max-w-3xl mx-auto space-y-6">
        <!-- Header -->
        <div class="animate-fade-in">
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white font-display tracking-tight">{{ __('Request Loan') }}</h1>
            <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">{{ __('Submit new loan application') }}</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white dark:bg-[#121826] rounded-2xl shadow-xs border border-gray-200/80 dark:border-white/5 p-6 sm:p-8 animate-slide-up">
            <form method="POST" action="{{ route('loans.store') }}" class="space-y-6">
                @csrf

                <!-- Amount -->
                <div>
                    <label for="amount" class="block text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-gray-400 mb-1.5">
                        {{ __('Amount (TZS)') }} <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs font-bold">TZS</span>
                        <input type="number" name="amount" id="amount" value="{{ old('amount') }}" required min="1" step="1000"
                               class="w-full pl-12 pr-4 py-2.5 bg-gray-50 dark:bg-white/[0.04] border border-gray-200 dark:border-white/10 rounded-xl text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-amber-400/20 focus:border-amber-400 transition-all @error('amount') border-rose-500 @enderror"
                               placeholder="{{ __('Amount') }}">
                    </div>
                    @error('amount')
                        <p class="mt-1.5 text-xs text-rose-500 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Purpose -->
                <div>
                    <label for="purpose" class="block text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-gray-400 mb-1.5">
                        {{ __('Purpose') }} <span class="text-rose-500">*</span>
                    </label>
                    <textarea name="purpose" id="purpose" rows="4" required
                              class="w-full px-4 py-2.5 bg-gray-50 dark:bg-white/[0.04] border border-gray-200 dark:border-white/10 rounded-xl text-gray-900 dark:text-white placeholder-gray-400 text-sm focus:ring-2 focus:ring-amber-400/20 focus:border-amber-400 transition-all @error('purpose') border-rose-500 @enderror"
                              placeholder="{{ __('Purpose of loan...') }}">{{ old('purpose') }}</textarea>
                    @error('purpose')
                        <p class="mt-1.5 text-xs text-rose-500 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100 dark:border-white/5">
                    <a href="{{ route('loans.index') }}" class="px-5 py-2.5 bg-gray-100 dark:bg-white/[0.05] hover:bg-gray-200 dark:hover:bg-white/[0.1] text-gray-700 dark:text-gray-300 font-bold rounded-xl transition-all text-sm">
                        {{ __('Cancel') }}
                    </a>
                    <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-300 hover:to-amber-400 text-gray-950 font-bold rounded-xl transition-all shadow-xs text-sm">
                        {{ __('Submit') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
