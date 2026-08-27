@php
    $user = auth()->user();
    $role = $user->role ?? 'user';
    $roleLabels = [
        'admin' => 'Administrator',
        'top-leader' => 'Top Leader',
        'leader' => 'Leader',
        'treasurer' => 'Treasurer',
        'regional-treasurer' => 'Regional Treasurer',
        'user' => 'Member'
    ];
@endphp

<!-- Mobile Sidebar Backdrop & Drawer -->
<div x-show="sidebarOpen" 
     x-cloak
     class="relative z-50 lg:hidden" 
     role="dialog" 
     aria-modal="true">
    <!-- Backdrop -->
    <div x-show="sidebarOpen" 
         x-transition:enter="transition-opacity ease-linear duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="sidebarOpen = false"
         class="fixed inset-0 bg-black/60 backdrop-blur-sm"></div>

    <div class="fixed inset-0 flex">
        <!-- Slide-over panel -->
        <div x-show="sidebarOpen" 
             x-transition:enter="transition ease-in-out duration-300 transform"
             x-transition:enter-start="-translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in-out duration-300 transform"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="-translate-x-full"
             class="relative mr-16 flex w-full max-w-xs flex-1">
            
            <div class="flex flex-col w-full bg-white dark:bg-[#121826] border-r border-gray-200 dark:border-white/10 shadow-2xl">
                <!-- Mobile Header -->
                <div class="flex items-center justify-between h-16 px-6 border-b border-gray-100 dark:border-white/5">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                        <img src="{{ asset('images/logo.png') }}" class="h-9 w-auto" alt="Arise Family">
                        <span class="text-lg font-bold font-display tracking-tight text-gray-900 dark:text-white">ARISE</span>
                    </a>
                    <button type="button" @click="sidebarOpen = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-white p-1 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Mobile Menu Items Container -->
                <div class="flex-1 overflow-y-auto px-4 py-4 space-y-6 no-scrollbar">
                    @include('layouts.partials.sidebar-nav-items')
                </div>

                <!-- Mobile Footer -->
                @include('layouts.partials.sidebar-footer')
            </div>
        </div>
    </div>
</div>

<!-- Desktop Fixed Sidebar -->
<aside class="hidden lg:flex lg:flex-col lg:w-64 xl:w-72 lg:fixed lg:inset-y-0 lg:left-0 z-40 bg-white dark:bg-[#121826] border-r border-gray-200/80 dark:border-white/10 shadow-sm transition-all duration-200">
    <!-- Brand Header -->
    <div class="flex items-center justify-between h-16 px-6 border-b border-gray-100 dark:border-white/5 shrink-0">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
            <img src="{{ asset('images/logo.png') }}" class="h-9 w-auto transition-transform group-hover:scale-105" alt="Arise Family">
            <div class="flex flex-col">
                <span class="text-base font-bold font-display tracking-tight text-gray-900 dark:text-white leading-tight">ARISE FAMILY</span>
                <span class="text-[10px] font-semibold uppercase tracking-wider text-amber-500">{{ $roleLabels[$role] ?? ucfirst($role) }}</span>
            </div>
        </a>
    </div>

    <!-- Scrollable Navigation Items -->
    <div class="flex-1 overflow-y-auto px-3.5 py-4 space-y-6 no-scrollbar">
        @include('layouts.partials.sidebar-nav-items')
    </div>

    <!-- Desktop Footer / User Profile & Settings -->
    @include('layouts.partials.sidebar-footer')
</aside>
