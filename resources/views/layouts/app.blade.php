<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5, user-scalable=yes">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Arise') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <script>
            if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark')
            } else {
                document.documentElement.classList.remove('dark')
            }
        </script>
    </head>
    <body class="font-sans antialiased bg-crextio-bg dark:bg-[#0B0F17] text-crextio-text dark:text-gray-100 min-h-screen" x-data="{ sidebarOpen: false }">
        <!-- Sidebar Component (Desktop Fixed + Mobile Drawer) -->
        @include('layouts.navigation')

        <!-- Main Layout Area (Offset by Sidebar on Desktop) -->
        <div class="lg:pl-64 xl:pl-72 flex flex-col min-h-screen transition-all duration-200">
            <!-- Top Navigation Bar -->
            <header class="sticky top-0 z-30 h-16 bg-white/90 dark:bg-[#0E131F]/90 backdrop-blur-md border-b border-gray-200/70 dark:border-white/5 flex items-center justify-between px-4 sm:px-6 lg:px-8 shrink-0 shadow-xs">
                <!-- Left: Mobile Menu Toggle & Breadcrumbs -->
                <div class="flex items-center gap-3">
                    <button type="button" 
                            @click="sidebarOpen = true" 
                            class="lg:hidden p-2 rounded-xl text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/[0.06] transition-colors focus:outline-none"
                            aria-label="Open Sidebar">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500">
                        <span>Arise</span>
                        <span>/</span>
                        <span class="text-amber-500 font-bold">{{ __(ucfirst(request()->segment(1) ?: 'Dashboard')) }}</span>
                    </div>
                </div>

                <!-- Right: Utilities (Region, Language, Theme, User) -->
                <div class="flex items-center gap-2 sm:gap-3">
                    @php
                        $user = auth()->user();
                        $role = $user->role ?? 'user';
                    @endphp

                    <!-- Region Context Badge (if active for admin/top-leader) -->
                    @if(in_array($role, ['top-leader', 'admin']) && session('selected_region'))
                        <div class="hidden md:flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-400/10 border border-amber-400/20 text-amber-500 text-xs font-semibold">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            </svg>
                            <span>{{ session('selected_region') }}</span>
                        </div>
                    @endif

                    <!-- Language Switcher in Top Bar -->
                    <div class="hidden sm:flex items-center gap-1 bg-gray-100 dark:bg-white/[0.05] p-1 rounded-full border border-gray-200 dark:border-white/5">
                        <a href="{{ route('locale.switch', 'en') }}" 
                           class="px-2.5 py-0.5 text-xs rounded-full font-bold transition-all {{ app()->getLocale() === 'en' ? 'bg-amber-400 text-gray-950 shadow-xs' : 'text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }}"
                           title="English">
                            🇬🇧 EN
                        </a>
                        <a href="{{ route('locale.switch', 'sw') }}" 
                           class="px-2.5 py-0.5 text-xs rounded-full font-bold transition-all {{ app()->getLocale() === 'sw' ? 'bg-amber-400 text-gray-950 shadow-xs' : 'text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }}"
                           title="Kiswahili">
                            🇹🇿 SW
                        </a>
                    </div>

                    <!-- Profile Link Button -->
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 p-1.5 sm:px-3 sm:py-1.5 rounded-full bg-gray-100 dark:bg-white/[0.05] hover:bg-gray-200 dark:hover:bg-white/[0.08] border border-gray-200 dark:border-white/5 transition-all text-xs font-semibold">
                        <div class="h-6 w-6 rounded-full overflow-hidden shrink-0 flex items-center justify-center bg-gradient-to-br from-amber-400 to-amber-500 text-gray-950 font-bold text-xs">
                            @if($user->profile_picture)
                                <img src="{{ Storage::url($user->profile_picture) }}" class="h-full w-full object-cover">
                            @else
                                <span>{{ substr($user->name, 0, 1) }}</span>
                            @endif
                        </div>
                        <span class="hidden sm:inline text-gray-800 dark:text-gray-200 truncate max-w-[120px]">{{ $user->name }}</span>
                    </a>
                </div>
            </header>

            <!-- Page Content (Renders any page slot/header/content) -->
            <main class="flex-1 w-full p-4 sm:p-6 lg:p-8 max-w-7xl mx-auto">
                {{ $header ?? '' }}
                {{ $slot ?? '' }}
                @yield('content')
            </main>
        </div>

        @stack('scripts')
    </body>
</html>
