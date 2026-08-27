<x-app-layout>
    <div class="max-w-3xl mx-auto space-y-6">
        <div class="animate-fade-in">
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white font-display tracking-tight">{{ __('Register New Member') }}</h1>
            <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">{{ __('Add a new member to the organization') }}</p>
        </div>

        <div class="bg-white dark:bg-[#121826] rounded-2xl shadow-xs border border-gray-200/80 dark:border-white/5 p-6 sm:p-8 animate-slide-up">
            <form method="POST" action="{{ route('members.store') }}" class="space-y-6">
                @csrf

                <!-- Name -->
                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-gray-400 mb-1.5">
                        {{ __('Full Name') }} <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required
                           class="w-full px-4 py-2.5 bg-gray-50 dark:bg-white/[0.04] border border-gray-200 dark:border-white/10 rounded-xl text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-amber-400/20 focus:border-amber-400 transition-all @error('name') border-rose-500 @enderror"
                           placeholder="John Doe">
                    @error('name')
                        <p class="mt-1.5 text-xs text-rose-500 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Phone and Email -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-gray-400 mb-1.5">
                            {{ __('Phone Number') }} <span class="text-rose-500">*</span>
                        </label>
                        <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" required
                               class="w-full px-4 py-2.5 bg-gray-50 dark:bg-white/[0.04] border border-gray-200 dark:border-white/10 rounded-xl text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-amber-400/20 focus:border-amber-400 transition-all @error('phone') border-rose-500 @enderror"
                               placeholder="+255...">
                        @error('phone')
                            <p class="mt-1.5 text-xs text-rose-500 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-gray-400 mb-1.5">
                            {{ __('Email Address') }}
                        </label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                               class="w-full px-4 py-2.5 bg-gray-50 dark:bg-white/[0.04] border border-gray-200 dark:border-white/10 rounded-xl text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-amber-400/20 focus:border-amber-400 transition-all @error('email') border-rose-500 @enderror"
                               placeholder="user@example.com">
                        @error('email')
                            <p class="mt-1.5 text-xs text-rose-500 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Join Date -->
                <div>
                    <label for="join_date" class="block text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-gray-400 mb-1.5">
                        {{ __('Join Date') }} <span class="text-rose-500">*</span>
                    </label>
                    <input type="date" name="join_date" id="join_date" value="{{ old('join_date', date('Y-m-d')) }}" required
                           class="w-full px-4 py-2.5 bg-gray-50 dark:bg-white/[0.04] border border-gray-200 dark:border-white/10 rounded-xl text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-amber-400/20 focus:border-amber-400 transition-all @error('join_date') border-rose-500 @enderror">
                    @error('join_date')
                        <p class="mt-1.5 text-xs text-rose-500 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100 dark:border-white/5">
                    <a href="{{ route('members.index') }}" class="px-5 py-2.5 bg-gray-100 dark:bg-white/[0.05] hover:bg-gray-200 dark:hover:bg-white/[0.1] text-gray-700 dark:text-gray-300 font-bold rounded-xl transition-all text-sm">
                        {{ __('Cancel') }}
                    </a>
                    <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-300 hover:to-amber-400 text-gray-950 font-bold rounded-xl transition-all shadow-xs text-sm">
                        {{ __('Register Member') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>