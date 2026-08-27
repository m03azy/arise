@php
    $user = auth()->user();
@endphp

<div class="border-t border-gray-200/80 dark:border-white/10 p-3.5 space-y-3 shrink-0 bg-gray-50/50 dark:bg-[#0E131F]/50">
    <!-- Utility Row: Language & Dark Mode -->
    <div class="flex items-center justify-between gap-2 px-1">
        <!-- Language Switcher Pills -->
        <div class="flex items-center gap-1 bg-gray-200/70 dark:bg-white/[0.06] p-0.5 rounded-lg border border-gray-300/40 dark:border-white/5">
            <a href="{{ route('locale.switch', 'en') }}" 
               class="px-2 py-0.5 text-[11px] rounded-md font-bold transition-all flex items-center gap-1 {{ app()->getLocale() === 'en' ? 'bg-white dark:bg-[#1A2234] text-gray-900 dark:text-amber-400 shadow-xs' : 'text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }}"
               title="English">
                <span>🇬🇧</span> <span>EN</span>
            </a>
            <a href="{{ route('locale.switch', 'sw') }}" 
               class="px-2 py-0.5 text-[11px] rounded-md font-bold transition-all flex items-center gap-1 {{ app()->getLocale() === 'sw' ? 'bg-white dark:bg-[#1A2234] text-gray-900 dark:text-amber-400 shadow-xs' : 'text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }}"
               title="Kiswahili">
                <span>🇹🇿</span> <span>SW</span>
            </a>
        </div>

        <!-- Theme Toggle -->
        <button 
            x-data="{ 
                darkMode: localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches),
                toggle() {
                    this.darkMode = !this.darkMode;
                    if (this.darkMode) {
                        document.documentElement.classList.add('dark');
                        localStorage.theme = 'dark';
                    } else {
                        document.documentElement.classList.remove('dark');
                        localStorage.theme = 'light';
                    }
                }
            }"
            @click="toggle()"
            class="p-1.5 rounded-lg bg-gray-200/70 dark:bg-white/[0.06] border border-gray-300/40 dark:border-white/5 text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white transition-colors"
            :title="darkMode ? 'Switch to Light Mode' : 'Switch to Dark Mode'"
        >
            <!-- Sun Icon (Light Mode trigger) -->
            <svg x-show="darkMode" class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            <!-- Moon Icon (Dark Mode trigger) -->
            <svg x-show="!darkMode" class="w-4 h-4 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
            </svg>
        </button>
    </div>

    <!-- User Profile Snippet Card -->
    <div class="relative" x-data="{ userMenuOpen: false }">
        <button @click="userMenuOpen = !userMenuOpen" 
                type="button"
                class="w-full flex items-center justify-between p-2 rounded-xl bg-white dark:bg-white/[0.04] border border-gray-200/80 dark:border-white/10 hover:border-amber-400/40 transition-all text-left group">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="h-9 w-9 rounded-xl overflow-hidden shrink-0 flex items-center justify-center bg-gradient-to-br from-amber-400 to-amber-500 text-gray-950 font-bold text-sm shadow-xs">
                    @if($user->profile_picture)
                        <img src="{{ Storage::url($user->profile_picture) }}" class="h-full w-full object-cover">
                    @else
                        <span>{{ substr($user->name, 0, 1) }}</span>
                    @endif
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-bold text-gray-900 dark:text-white truncate group-hover:text-amber-500 transition-colors">
                        {{ $user->name }}
                    </p>
                    <p class="text-[11px] text-gray-500 dark:text-gray-400 truncate">
                        {{ $user->email }}
                    </p>
                </div>
            </div>
            <svg class="w-4 h-4 text-gray-400 transition-transform duration-200 shrink-0 ml-1" :class="{'rotate-180': userMenuOpen}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
            </svg>
        </button>

        <!-- User Dropdown Menu -->
        <div x-show="userMenuOpen" 
             @click.outside="userMenuOpen = false" 
             x-cloak
             x-transition:enter="transition ease-out duration-100"
             x-transition:enter-start="transform opacity-0 scale-95"
             x-transition:enter-end="transform opacity-100 scale-100"
             class="absolute bottom-full left-0 mb-2 w-full z-50 bg-white dark:bg-[#1A2234] border border-gray-200 dark:border-white/10 rounded-xl shadow-2xl py-1.5 divide-y divide-gray-100 dark:divide-white/5">
            <div class="px-3.5 py-2">
                <p class="text-xs font-semibold text-gray-900 dark:text-white truncate">{{ $user->name }}</p>
                <p class="text-[10px] text-amber-500 font-medium capitalize">{{ str_replace('-', ' ', $user->role) }}</p>
            </div>
            <div class="py-1">
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-3.5 py-2 text-xs text-gray-700 dark:text-gray-300 hover:bg-amber-500/10 hover:text-amber-500 transition-colors">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span>{{ __('Profile Settings') }}</span>
                </a>
            </div>
            <div class="py-1">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-2 px-3.5 py-2 text-xs text-rose-500 hover:bg-rose-500/10 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>{{ __('Log Out') }}</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
