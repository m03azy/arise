@php
    $user = auth()->user();
    $role = $user->role ?? 'user';
@endphp

<!-- Region Selector (for Admin & Top-Leader) -->
@if(in_array($role, ['top-leader', 'admin']))
    @php
        $availableRegions = \App\Models\Region::orderBy('name')->pluck('name');
        $selectedRegion = session('selected_region');
    @endphp
    <div class="px-1" x-data="{ regionOpen: false }">
        <div class="relative">
            <button @click="regionOpen = !regionOpen" 
                    type="button"
                    class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl bg-gray-50 dark:bg-white/[0.04] border border-gray-200 dark:border-white/10 text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-white/[0.07] transition-all">
                <div class="flex items-center gap-2 truncate">
                    <svg class="w-4 h-4 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span class="truncate">{{ $selectedRegion ?? __('All Regions') }}</span>
                </div>
                <svg class="w-3.5 h-3.5 text-gray-400 transition-transform duration-200" :class="{'rotate-180': regionOpen}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <!-- Region Dropdown Menu -->
            <div x-show="regionOpen" 
                 @click.outside="regionOpen = false" 
                 x-cloak
                 x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="transform opacity-0 scale-95"
                 x-transition:enter-end="transform opacity-100 scale-100"
                 class="absolute top-full left-0 mt-1 w-full z-50 bg-white dark:bg-[#1A2234] border border-gray-200 dark:border-white/10 rounded-xl shadow-xl py-1 max-h-56 overflow-y-auto">
                <form method="POST" action="{{ route('admin.select-region') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-3.5 py-2 text-xs font-medium hover:bg-amber-500/10 hover:text-amber-500 transition-colors {{ empty($selectedRegion) ? 'font-bold text-amber-500 bg-amber-500/5' : 'text-gray-700 dark:text-gray-200' }}">
                        {{ __('All Regions') }}
                    </button>
                    <input type="hidden" name="region" value="">
                </form>
                <div class="border-t border-gray-100 dark:border-white/5 my-1"></div>
                @foreach($availableRegions as $rName)
                    <form method="POST" action="{{ route('admin.select-region') }}">
                        @csrf
                        <input type="hidden" name="region" value="{{ $rName }}">
                        <button type="submit" class="w-full text-left px-3.5 py-2 text-xs font-medium hover:bg-amber-500/10 hover:text-amber-500 transition-colors {{ $selectedRegion === $rName ? 'font-bold text-amber-500 bg-amber-500/5' : 'text-gray-700 dark:text-gray-200' }}">
                            {{ $rName }}
                        </button>
                    </form>
                @endforeach
            </div>
        </div>
    </div>
@endif

<!-- Section 1: Overview -->
<div class="space-y-1">
    <div class="px-3 text-[11px] font-bold uppercase tracking-wider text-gray-400 dark:text-gray-500">
        {{ __('Overview') }}
    </div>

    <!-- Dashboard -->
    <a href="{{ route('dashboard') }}" 
       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ request()->routeIs('dashboard') ? 'bg-amber-400/15 text-amber-500 dark:text-amber-400 font-semibold shadow-sm' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-white/[0.04] hover:text-gray-900 dark:hover:text-white' }}">
        <svg class="w-5 h-5 shrink-0 transition-colors {{ request()->routeIs('dashboard') ? 'text-amber-500 dark:text-amber-400' : 'text-gray-400 group-hover:text-gray-600 dark:group-hover:text-gray-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
        </svg>
        <span class="truncate">{{ __('Dashboard') }}</span>
    </a>

    <!-- My Dashboard (User only) -->
    @if($role === 'user')
        <a href="{{ route('member.dashboard') }}" 
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ request()->routeIs('member.*') ? 'bg-amber-400/15 text-amber-500 dark:text-amber-400 font-semibold shadow-sm' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-white/[0.04] hover:text-gray-900 dark:hover:text-white' }}">
            <svg class="w-5 h-5 shrink-0 transition-colors {{ request()->routeIs('member.*') ? 'text-amber-500 dark:text-amber-400' : 'text-gray-400 group-hover:text-gray-600 dark:group-hover:text-gray-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            <span class="truncate">{{ __('My Dashboard') }}</span>
        </a>
    @endif

    <!-- Treasurer Dashboard -->
    @if(in_array($role, ['treasurer', 'regional-treasurer', 'top-leader', 'admin']))
        <a href="{{ route('treasurer.dashboard') }}" 
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ request()->routeIs('treasurer.*') ? 'bg-amber-400/15 text-amber-500 dark:text-amber-400 font-semibold shadow-sm' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-white/[0.04] hover:text-gray-900 dark:hover:text-white' }}">
            <svg class="w-5 h-5 shrink-0 transition-colors {{ request()->routeIs('treasurer.*') ? 'text-amber-500 dark:text-amber-400' : 'text-gray-400 group-hover:text-gray-600 dark:group-hover:text-gray-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span class="truncate">{{ __('Treasurer') }}</span>
        </a>
    @endif
</div>

<!-- Section 2: Operations -->
<div class="space-y-1 pt-2">
    <div class="px-3 text-[11px] font-bold uppercase tracking-wider text-gray-400 dark:text-gray-500">
        {{ __('Operations') }}
    </div>

    <!-- Members / People -->
    @if(in_array($role, ['leader', 'top-leader', 'admin']))
        <a href="{{ route('members.index') }}" 
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ request()->routeIs('members.*') ? 'bg-amber-400/15 text-amber-500 dark:text-amber-400 font-semibold shadow-sm' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-white/[0.04] hover:text-gray-900 dark:hover:text-white' }}">
            <svg class="w-5 h-5 shrink-0 transition-colors {{ request()->routeIs('members.*') ? 'text-amber-500 dark:text-amber-400' : 'text-gray-400 group-hover:text-gray-600 dark:group-hover:text-gray-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            <span class="truncate">{{ __('Members') }}</span>
        </a>
    @endif

    <!-- Contributions -->
    <div class="space-y-1">
        <a href="{{ route('contributions.index') }}" 
           class="flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ request()->routeIs('contributions.index') ? 'bg-amber-400/15 text-amber-500 dark:text-amber-400 font-semibold shadow-sm' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-white/[0.04] hover:text-gray-900 dark:hover:text-white' }}">
            <div class="flex items-center gap-3 truncate">
                <svg class="w-5 h-5 shrink-0 transition-colors {{ request()->routeIs('contributions.index') ? 'text-amber-500 dark:text-amber-400' : 'text-gray-400 group-hover:text-gray-600 dark:group-hover:text-gray-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                <span class="truncate">{{ __('Contributions') }}</span>
            </div>
            <a href="{{ route('contributions.create') }}" 
               class="shrink-0 text-[11px] font-bold px-2 py-0.5 rounded-md bg-amber-400/20 text-amber-600 dark:text-amber-300 hover:bg-amber-400 hover:text-gray-950 transition-colors"
               title="{{ __('Record Contribution') }}">
                + Record
            </a>
        </a>
    </div>

    <!-- Loans -->
    <a href="{{ route('loans.index') }}" 
       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ request()->routeIs('loans.index') || request()->routeIs('loans.show') || request()->routeIs('loans.create') ? 'bg-amber-400/15 text-amber-500 dark:text-amber-400 font-semibold shadow-sm' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-white/[0.04] hover:text-gray-900 dark:hover:text-white' }}">
        <svg class="w-5 h-5 shrink-0 transition-colors {{ request()->routeIs('loans.index') || request()->routeIs('loans.show') || request()->routeIs('loans.create') ? 'text-amber-500 dark:text-amber-400' : 'text-gray-400 group-hover:text-gray-600 dark:group-hover:text-gray-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
        </svg>
        <span class="truncate">{{ __('Loans') }}</span>
    </a>

    <!-- Pending Loans (Leaders & Admins) -->
    @if(in_array($role, ['leader', 'top-leader', 'admin']))
        <a href="{{ route('loans.pending') }}" 
           class="flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ request()->routeIs('loans.pending') ? 'bg-amber-400/15 text-amber-500 dark:text-amber-400 font-semibold shadow-sm' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-white/[0.04] hover:text-gray-900 dark:hover:text-white' }}">
            <div class="flex items-center gap-3 truncate">
                <svg class="w-5 h-5 shrink-0 transition-colors {{ request()->routeIs('loans.pending') ? 'text-amber-500 dark:text-amber-400' : 'text-gray-400 group-hover:text-gray-600 dark:group-hover:text-gray-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="truncate">{{ __('Pending Loans') }}</span>
            </div>
            <span class="w-2 h-2 rounded-full bg-amber-400 shrink-0"></span>
        </a>
    @endif

    <!-- Penalties -->
    @if(in_array($role, ['leader', 'top-leader', 'admin', 'treasurer', 'regional-treasurer']))
        <a href="{{ route('penalties.index') }}" 
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ request()->routeIs('penalties.*') ? 'bg-amber-400/15 text-amber-500 dark:text-amber-400 font-semibold shadow-sm' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-white/[0.04] hover:text-gray-900 dark:hover:text-white' }}">
            <svg class="w-5 h-5 shrink-0 transition-colors {{ request()->routeIs('penalties.*') ? 'text-amber-500 dark:text-amber-400' : 'text-gray-400 group-hover:text-gray-600 dark:group-hover:text-gray-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <span class="truncate">{{ __('Penalties') }}</span>
        </a>
    @endif

    <!-- Messages -->
    @if(in_array($role, ['admin', 'leader', 'top-leader']))
        <a href="{{ route('messages.index') }}" 
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ request()->routeIs('messages.*') ? 'bg-amber-400/15 text-amber-500 dark:text-amber-400 font-semibold shadow-sm' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-white/[0.04] hover:text-gray-900 dark:hover:text-white' }}">
            <svg class="w-5 h-5 shrink-0 transition-colors {{ request()->routeIs('messages.*') ? 'text-amber-500 dark:text-amber-400' : 'text-gray-400 group-hover:text-gray-600 dark:group-hover:text-gray-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
            </svg>
            <span class="truncate">{{ __('Messages') }}</span>
        </a>
    @endif
</div>

<!-- Section 3: Management (Admin & Top Leader) -->
@if(in_array($role, ['top-leader', 'admin']))
    <div class="space-y-1 pt-2">
        <div class="px-3 text-[11px] font-bold uppercase tracking-wider text-gray-400 dark:text-gray-500">
            {{ __('Management') }}
        </div>

        <!-- Users -->
        <a href="{{ route('users.index') }}" 
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ request()->routeIs('users.*') ? 'bg-amber-400/15 text-amber-500 dark:text-amber-400 font-semibold shadow-sm' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-white/[0.04] hover:text-gray-900 dark:hover:text-white' }}">
            <svg class="w-5 h-5 shrink-0 transition-colors {{ request()->routeIs('users.*') ? 'text-amber-500 dark:text-amber-400' : 'text-gray-400 group-hover:text-gray-600 dark:group-hover:text-gray-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            <span class="truncate">{{ __('Users') }}</span>
        </a>

        <!-- Regions -->
        <a href="{{ route('regions.index') }}" 
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ request()->routeIs('regions.*') ? 'bg-amber-400/15 text-amber-500 dark:text-amber-400 font-semibold shadow-sm' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-white/[0.04] hover:text-gray-900 dark:hover:text-white' }}">
            <svg class="w-5 h-5 shrink-0 transition-colors {{ request()->routeIs('regions.*') ? 'text-amber-500 dark:text-amber-400' : 'text-gray-400 group-hover:text-gray-600 dark:group-hover:text-gray-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span class="truncate">{{ __('Regions') }}</span>
        </a>

        <!-- Suggested Members -->
        @if($role === 'top-leader')
            <a href="{{ route('suggested-members.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ request()->routeIs('suggested-members.*') ? 'bg-amber-400/15 text-amber-500 dark:text-amber-400 font-semibold shadow-sm' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-white/[0.04] hover:text-gray-900 dark:hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0 transition-colors {{ request()->routeIs('suggested-members.*') ? 'text-amber-500 dark:text-amber-400' : 'text-gray-400 group-hover:text-gray-600 dark:group-hover:text-gray-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
                <span class="truncate">{{ __('Suggested Members') }}</span>
            </a>
        @endif
    </div>
@endif

<!-- Section 4: Reports & Analytics -->
@if(in_array($role, ['top-leader', 'admin', 'treasurer', 'regional-treasurer']))
    <div class="space-y-1 pt-2">
        <div class="px-3 text-[11px] font-bold uppercase tracking-wider text-gray-400 dark:text-gray-500">
            {{ __('Reports') }}
        </div>

        <a href="{{ route('reports.index') }}" 
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ request()->routeIs('reports.*') ? 'bg-amber-400/15 text-amber-500 dark:text-amber-400 font-semibold shadow-sm' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-white/[0.04] hover:text-gray-900 dark:hover:text-white' }}">
            <svg class="w-5 h-5 shrink-0 transition-colors {{ request()->routeIs('reports.*') ? 'text-amber-500 dark:text-amber-400' : 'text-gray-400 group-hover:text-gray-600 dark:group-hover:text-gray-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
            <span class="truncate">{{ __('Financial Reports') }}</span>
        </a>
    </div>
@endif
