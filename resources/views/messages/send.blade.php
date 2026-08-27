<x-app-layout>
    <div class="space-y-6 max-w-4xl mx-auto">
        <div class="animate-fade-in">
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white font-display tracking-tight">{{ __('Send Message') }}</h1>
            <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">Communicate with members, leaders, and staff</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Single Send -->
            <div class="bg-white dark:bg-[#121826] rounded-2xl shadow-xs border border-gray-200/80 dark:border-white/5 p-6 animate-slide-up">
                <h3 class="text-base font-bold text-gray-900 dark:text-white mb-4">{{ __('Direct Message') }}</h3>
                <form action="{{ route('messages.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="receiver_id" class="block text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-gray-400 mb-1.5">{{ __('Select Receiver') }}</label>
                        <select name="receiver_id" id="receiver_id" required class="w-full px-4 py-2.5 bg-gray-50 dark:bg-[#1A2234] border border-gray-200 dark:border-white/10 rounded-xl text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-amber-400/20 focus:border-amber-400 transition-all">
                            <option value="" class="bg-white dark:bg-[#1A2234] text-gray-700 dark:text-gray-300">Select a user</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" class="bg-white dark:bg-[#1A2234] text-gray-900 dark:text-white">{{ $user->name }} ({{ $user->role }})</option>
                            @endforeach
                        </select>
                        @error('receiver_id')
                            <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="message" class="block text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-gray-400 mb-1.5">{{ __('Message') }}</label>
                        <textarea name="message" id="message" rows="4" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-white/[0.04] border border-gray-200 dark:border-white/10 rounded-xl text-gray-900 dark:text-white placeholder-gray-400 text-sm focus:ring-2 focus:ring-amber-400/20 focus:border-amber-400 transition-all" placeholder="Enter your message..."></textarea>
                        @error('message')
                            <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="w-full px-5 py-2.5 bg-gray-900 dark:bg-white dark:text-gray-950 hover:bg-gray-800 text-white font-bold rounded-xl transition-all shadow-xs text-sm">
                        {{ __('Send Direct Message') }}
                    </button>
                </form>
            </div>

            <!-- Bulk Send -->
            <div class="bg-white dark:bg-[#121826] rounded-2xl shadow-xs border border-gray-200/80 dark:border-white/5 p-6 animate-slide-up" style="animation-delay: 0.05s;">
                <h3 class="text-base font-bold text-gray-900 dark:text-white mb-4">{{ __('Bulk Broadcast') }}</h3>
                <form action="{{ route('messages.bulkStore') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="receiver_ids" class="block text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-gray-400 mb-1.5">{{ __('Select Multiple Receivers') }}</label>
                        <select name="receiver_ids[]" id="receiver_ids" multiple required class="w-full px-4 py-2 bg-gray-50 dark:bg-[#1A2234] border border-gray-200 dark:border-white/10 rounded-xl text-gray-900 dark:text-white text-xs focus:ring-2 focus:ring-amber-400/20 focus:border-amber-400 transition-all h-28">
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" class="bg-white dark:bg-[#1A2234] text-gray-900 dark:text-white p-1">{{ $user->name }} ({{ $user->role }})</option>
                            @endforeach
                        </select>
                        @error('receiver_ids')
                            <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="message_bulk" class="block text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-gray-400 mb-1.5">{{ __('Broadcast Message') }}</label>
                        <textarea name="message" id="message_bulk" rows="3" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-white/[0.04] border border-gray-200 dark:border-white/10 rounded-xl text-gray-900 dark:text-white placeholder-gray-400 text-sm focus:ring-2 focus:ring-amber-400/20 focus:border-amber-400 transition-all" placeholder="Enter broadcast text..."></textarea>
                        @error('message')
                            <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="w-full px-5 py-2.5 bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-300 hover:to-amber-400 text-gray-950 font-bold rounded-xl transition-all shadow-xs text-sm">
                        {{ __('Send Broadcast') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
