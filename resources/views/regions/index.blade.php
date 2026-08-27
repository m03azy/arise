<x-app-layout>
    <div class="space-y-6">
        <!-- Header -->
        <div class="animate-fade-in">
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white font-display tracking-tight">{{ __('Regional Management') }}</h1>
            <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">{{ __('Assign leaders and treasurers to regions') }}</p>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="p-4 bg-emerald-500/10 border-l-4 border-emerald-500 rounded-xl animate-slide-up flex items-center">
                <svg class="w-5 h-5 text-emerald-500 mr-2 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <p class="text-emerald-700 dark:text-emerald-300 font-medium text-sm">{{ session('success') }}</p>
            </div>
        @endif

        @if(session('error'))
            <div class="p-4 bg-rose-500/10 border-l-4 border-rose-500 rounded-xl animate-slide-up flex items-center">
                <svg class="w-5 h-5 text-rose-500 mr-2 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                </svg>
                <p class="text-rose-700 dark:text-rose-300 font-medium text-sm">{{ session('error') }}</p>
            </div>
        @endif

        <!-- Region Management Actions -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-2">
            <!-- Add New Region Form -->
            <div class="bg-white dark:bg-[#121826] rounded-2xl shadow-xs border border-gray-200/80 dark:border-white/5 p-6 animate-slide-up">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4 font-display">{{ __('Add New Region') }}</h3>
                <form method="POST" action="{{ route('regions.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-gray-400 mb-1.5">{{ __('Region Name') }}</label>
                        <input type="text" name="name" required placeholder="e.g., North, South, Central East..." 
                               class="w-full px-4 py-2.5 bg-gray-50 dark:bg-white/[0.04] border border-gray-200 dark:border-white/10 rounded-xl text-gray-900 dark:text-white placeholder-gray-400 text-sm focus:ring-2 focus:ring-amber-400/20 focus:border-amber-400 transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-gray-400 mb-1.5">{{ __('Description (Optional)') }}</label>
                        <textarea name="description" rows="2" placeholder="Brief description..." 
                                  class="w-full px-4 py-2.5 bg-gray-50 dark:bg-white/[0.04] border border-gray-200 dark:border-white/10 rounded-xl text-gray-900 dark:text-white placeholder-gray-400 text-sm focus:ring-2 focus:ring-amber-400/20 focus:border-amber-400 transition-all"></textarea>
                    </div>
                    <button type="submit" class="w-full px-5 py-2.5 bg-gray-900 dark:bg-white dark:text-gray-950 hover:bg-gray-800 dark:hover:bg-gray-100 text-white font-bold rounded-xl transition-all shadow-xs text-sm">
                        {{ __('Create Region') }}
                    </button>
                </form>
            </div>

            <!-- Assign Leader Form -->
            <div class="bg-white dark:bg-[#121826] rounded-2xl shadow-xs border border-gray-200/80 dark:border-white/5 p-6 animate-slide-up" style="animation-delay: 0.05s;">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4 font-display">{{ __('Assign User to Region') }}</h3>
                <form method="POST" action="{{ route('regions.assign') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-gray-400 mb-1.5">{{ __('Select Region') }}</label>
                        <select name="region" required class="w-full px-4 py-2.5 bg-gray-50 dark:bg-[#1A2234] border border-gray-200 dark:border-white/10 rounded-xl text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-amber-400/20 focus:border-amber-400 transition-all">
                            <option value="" class="bg-white dark:bg-[#1A2234] text-gray-700 dark:text-gray-300">{{ __('Choose a region...') }}</option>
                            @foreach($allRegions as $r)
                                <option value="{{ $r->name }}" class="bg-white dark:bg-[#1A2234] text-gray-900 dark:text-white">{{ $r->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-gray-400 mb-1.5">{{ __('Select User (to promote/assign)') }}</label>
                        <select name="leader_id" required class="w-full px-4 py-2.5 bg-gray-50 dark:bg-[#1A2234] border border-gray-200 dark:border-white/10 rounded-xl text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-amber-400/20 focus:border-amber-400 transition-all">
                            <option value="" class="bg-white dark:bg-[#1A2234] text-gray-700 dark:text-gray-300">{{ __('Choose a user...') }}</option>
                            @foreach($availableLeaders as $u)
                                <option value="{{ $u->id }}" class="bg-white dark:bg-[#1A2234] text-gray-900 dark:text-white">
                                    {{ $u->name }} 
                                    [{{ ucfirst(str_replace('-', ' ', $u->role)) }}] 
                                    {{ $u->region ? " - Current: {$u->region}" : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-gray-400 mb-1.5">{{ __('Assign Role') }}</label>
                        <select name="role" required class="w-full px-4 py-2.5 bg-gray-50 dark:bg-[#1A2234] border border-gray-200 dark:border-white/10 rounded-xl text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-amber-400/20 focus:border-amber-400 transition-all">
                            <option value="leader" class="bg-white dark:bg-[#1A2234] text-gray-900 dark:text-white">{{ __('Regional Leader') }}</option>
                            <option value="regional-treasurer" class="bg-white dark:bg-[#1A2234] text-gray-900 dark:text-white">{{ __('Regional Treasurer') }}</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full px-5 py-2.5 bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-300 hover:to-amber-400 text-gray-950 font-bold rounded-xl transition-all shadow-xs text-sm">
                        {{ __('Assign Region') }}
                    </button>
                </form>
            </div>
        </div>

        <!-- Regions List -->
        <div class="space-y-6">
            @forelse($allRegions as $region)
                @php
                    $regionLeaders = $leadersByRegion->get($region->name, collect());
                @endphp
                <div class="bg-white dark:bg-[#121826] rounded-2xl shadow-xs overflow-hidden border border-gray-200/80 dark:border-white/5 animate-slide-up" style="animation-delay: {{ $loop->index * 0.05 }}s;">
                    <div class="bg-gray-50/80 dark:bg-white/[0.02] px-6 py-4 flex items-center justify-between border-b border-gray-100 dark:border-white/5">
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white font-display">{{ $region->name }}</h3>
                            @if($region->description)
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ $region->description }}</p>
                            @endif
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="px-3 py-1 bg-white dark:bg-white/[0.05] border border-gray-200/80 dark:border-white/10 text-gray-700 dark:text-gray-300 text-xs font-semibold rounded-full shadow-xs">
                                {{ $regionLeaders->count() }} {{ __('Leaders/Treasurers') }}
                            </span>
                        </div>
                    </div>

                    <div class="p-6">
                        @if($regionLeaders->count() > 0)
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach($regionLeaders as $leader)
                                    <div class="group bg-gray-50/60 dark:bg-white/[0.03] border border-gray-200/60 dark:border-white/5 rounded-xl p-4 hover:border-amber-400/50 transition-all">
                                        <div class="flex items-center justify-between mb-3">
                                            <div class="flex items-center gap-3">
                                                <div class="h-10 w-10 bg-gradient-to-br from-amber-400 to-amber-500 text-gray-950 rounded-xl flex items-center justify-center font-bold text-sm shadow-xs">
                                                    <span>{{ substr($leader->name, 0, 1) }}</span>
                                                </div>
                                                <div>
                                                    <p class="text-sm font-bold text-gray-900 dark:text-white">{{ $leader->name }}</p>
                                                    <p class="text-xs text-amber-600 dark:text-amber-400 font-semibold">{{ ucfirst(str_replace('-', ' ', $leader->role)) }}</p>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center justify-between pt-3 border-t border-gray-200/50 dark:border-white/5">
                                            <div class="flex items-center text-gray-500 dark:text-gray-400 text-xs">
                                                <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                                </svg>
                                                {{ $leader->members_count }} {{ __('members') }}
                                            </div>
                                            <form method="POST" action="{{ route('regions.remove', $leader->id) }}" class="inline" onsubmit="return confirm('Remove leader from this region?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-1 rounded-lg text-gray-400 hover:text-rose-500 hover:bg-rose-500/10 transition-colors" title="{{ __('Remove') }}">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-6 bg-gray-50/50 dark:bg-white/[0.02] rounded-xl border border-dashed border-gray-200 dark:border-white/10">
                                <p class="text-sm text-gray-500 dark:text-gray-400 italic">{{ __('No leaders assigned to this region yet') }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="bg-white dark:bg-[#121826] rounded-2xl shadow-xs border border-gray-200/80 dark:border-white/5 p-12 text-center animate-fade-in">
                    <svg class="w-12 h-12 text-gray-300 dark:text-gray-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                    </svg>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-1 font-display">{{ __('No regions created yet') }}</h3>
                    <p class="text-gray-500 dark:text-gray-400 text-sm">{{ __('Add your first region using the form above') }}</p>
                </div>
            @endforelse
        </div>

        <!-- Unassigned Leaders -->
        @if($unassignedLeaders->count() > 0)
            <div class="bg-amber-500/10 dark:bg-amber-400/[0.05] rounded-2xl border border-amber-500/20 p-6 animate-slide-up">
                <div class="flex items-center mb-4">
                    <div class="p-2 bg-amber-500/20 rounded-xl mr-3 text-amber-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-gray-900 dark:text-white font-display">{{ __('Unassigned Leaders & Treasurers') }}</h3>
                    <span class="ml-auto px-2.5 py-0.5 bg-amber-500/20 text-amber-600 dark:text-amber-400 text-xs font-bold rounded-full">
                        {{ $unassignedLeaders->count() }}
                    </span>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3">
                    @foreach($unassignedLeaders as $leader)
                        <div class="bg-white dark:bg-[#121826] border border-amber-500/20 rounded-xl p-3 flex items-center shadow-xs">
                            <div class="h-8 w-8 bg-amber-400/20 text-amber-600 dark:text-amber-400 rounded-lg flex items-center justify-center font-bold text-xs mr-3">
                                <span>{{ substr($leader->name, 0, 1) }}</span>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-gray-900 dark:text-white truncate">{{ $leader->name }}</p>
                                <p class="text-[10px] text-amber-600 dark:text-amber-400 font-semibold">{{ ucfirst(str_replace('-', ' ', $leader->role)) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
