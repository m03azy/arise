<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5, user-scalable=yes">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-100 antialiased bg-[#0B0F17] selection:bg-amber-400 selection:text-gray-950 relative min-h-screen overflow-x-hidden">
        <!-- Ambient Decorative Glows -->
        <div class="fixed top-0 left-0 w-96 h-96 bg-amber-500/10 rounded-full blur-3xl pointer-events-none -translate-x-1/2 -translate-y-1/2"></div>
        <div class="fixed bottom-0 right-0 w-[30rem] h-[30rem] bg-amber-600/10 rounded-full blur-3xl pointer-events-none translate-x-1/3 translate-y-1/3"></div>
        <div class="fixed top-1/3 right-1/4 w-80 h-80 bg-purple-900/10 rounded-full blur-3xl pointer-events-none"></div>

        <!-- Floating Top Bar with Language Translation Selector -->
        <div class="fixed top-4 right-4 sm:top-6 sm:right-6 z-50 flex items-center gap-1.5 bg-[#121826]/80 backdrop-blur-xl px-3 py-1.5 rounded-full border border-white/10 shadow-[0_4px_20px_rgba(0,0,0,0.4)]">
            <div class="flex items-center text-xs text-gray-400 pl-1 mr-1">
                <svg class="w-4 h-4 mr-1.5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9m7-10h-6m2 0a17.935 17.935 0 01-1.048 4.5m1.048-4.5h4.1m-4.1 0L19 19m-4.1-4.5L12 9m-5 0h10" />
                </svg>
                <span class="font-medium hidden sm:inline">{{ __('Language') }}</span>
            </div>
            <a href="{{ route('locale.switch', 'en') }}" 
               class="px-2.5 py-1 text-xs rounded-full font-semibold transition-all flex items-center gap-1.5 {{ app()->getLocale() === 'en' ? 'bg-gradient-to-r from-amber-400 to-amber-500 text-gray-950 shadow-md font-bold' : 'text-gray-400 hover:text-white hover:bg-white/5' }}"
               title="English">
                <span>🇬🇧</span> <span class="tracking-wider">EN</span>
            </a>
            <a href="{{ route('locale.switch', 'sw') }}" 
               class="px-2.5 py-1 text-xs rounded-full font-semibold transition-all flex items-center gap-1.5 {{ app()->getLocale() === 'sw' ? 'bg-gradient-to-r from-amber-400 to-amber-500 text-gray-950 shadow-md font-bold' : 'text-gray-400 hover:text-white hover:bg-white/5' }}"
               title="Kiswahili">
                <span>🇹🇿</span> <span class="tracking-wider">SW</span>
            </a>
        </div>

        <div class="min-h-screen flex relative z-10">
            <!-- Left Side: Image/Brand Showcase -->
            <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden bg-gradient-to-br from-[#0e1422] to-[#080b12] border-r border-white/5">
                <img src="https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" class="absolute inset-0 w-full h-full object-cover mix-blend-overlay opacity-30" alt="Background">
                <div class="absolute inset-0 bg-gradient-to-t from-[#0B0F17] via-transparent to-[#0B0F17]/60"></div>
                
                <div class="relative z-10 p-12 lg:p-16 flex flex-col justify-between h-full text-white w-full">
                    <div class="flex items-center gap-3">
                        <x-application-logo class="w-12 h-12 fill-current text-amber-400" />
                        <span class="text-2xl font-bold font-display tracking-tight text-white">ARISE</span>
                    </div>

                    <div class="space-y-6 max-w-lg">
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-amber-400/10 border border-amber-400/20 text-amber-300 text-xs font-semibold uppercase tracking-wider">
                            <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                            Community Financial Management
                        </div>
                        <h1 class="text-4xl xl:text-5xl font-bold font-display leading-tight text-white">
                            Track your savings,<br>
                            <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 via-amber-300 to-yellow-200">Invest better</span> together.
                        </h1>
                        <p class="text-gray-400 text-base leading-relaxed">
                            Empowering communities with transparent financial tracking, automated loan management, and collaborative investment growth.
                        </p>

                        <div class="grid grid-cols-2 gap-4 pt-4">
                            <div class="bg-white/[0.03] border border-white/10 rounded-2xl p-4 backdrop-blur-md">
                                <div class="text-2xl font-bold text-amber-400 font-display">100%</div>
                                <div class="text-xs text-gray-400 mt-1 font-medium">Transparent Ledger</div>
                            </div>
                            <div class="bg-white/[0.03] border border-white/10 rounded-2xl p-4 backdrop-blur-md">
                                <div class="text-2xl font-bold text-amber-400 font-display">2-Tier</div>
                                <div class="text-xs text-gray-400 mt-1 font-medium">Secure Loan Approval</div>
                            </div>
                        </div>
                    </div>

                    <div class="text-xs text-gray-500 flex items-center justify-between pt-8 border-t border-white/5">
                        <span>&copy; {{ date('Y') }} Arise Family. All rights reserved.</span>
                        <span>Secure & Encrypted</span>
                    </div>
                </div>
            </div>

            <!-- Right Side: Form Container -->
            <div class="w-full lg:w-1/2 flex items-center justify-center p-4 sm:p-8 lg:p-12 relative">
                <div class="w-full max-w-md">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
