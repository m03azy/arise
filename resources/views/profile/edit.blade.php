<x-app-layout>
    <div class="space-y-6">
        <div class="animate-fade-in">
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white font-display tracking-tight">{{ __('Profile Settings') }}</h1>
            <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">Manage your account information and preferences</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
            <!-- Sidebar Profile Card -->
            <div class="lg:col-span-1">
                <div class="bg-white dark:bg-[#121826] rounded-2xl shadow-xs p-6 border border-gray-200/80 dark:border-white/5 lg:sticky lg:top-24">
                    <div class="flex flex-col items-center">
                        <div class="h-28 w-28 rounded-2xl overflow-hidden shadow-xs bg-gradient-to-br from-amber-400 to-amber-500 p-0.5">
                            <div class="h-full w-full rounded-[14px] overflow-hidden bg-white dark:bg-[#1A2234] flex items-center justify-center">
                                @if($user->profile_picture)
                                    <img src="{{ Storage::url($user->profile_picture) }}" class="h-full w-full object-cover" alt="{{ $user->name }}">
                                @else
                                    <div class="text-gray-900 dark:text-amber-400 font-bold text-4xl">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="mt-4 text-center w-full">
                            <h2 class="text-base font-bold text-gray-900 dark:text-white truncate">{{ $user->name }}</h2>
                            <p class="text-xs text-gray-500 dark:text-gray-400 truncate mt-0.5">{{ $user->email }}</p>
                            <div class="mt-3 flex flex-wrap justify-center gap-1.5">
                                <span class="px-2.5 py-0.5 bg-amber-400/10 text-amber-600 dark:text-amber-400 text-[10px] font-bold uppercase rounded-full border border-amber-400/20">{{ $user->role }}</span>
                                <span class="px-2.5 py-0.5 bg-gray-100 dark:bg-white/[0.05] text-gray-700 dark:text-gray-300 text-[10px] font-bold uppercase rounded-full">{{ $user->region ?? 'Central' }}</span>
                            </div>
                        </div>

                        <div class="mt-5 w-full pt-4 border-t border-gray-100 dark:border-white/5 flex justify-center gap-6 text-center text-xs">
                            <div>
                                <p class="text-[10px] font-bold uppercase text-gray-400">Status</p>
                                <p class="font-bold text-emerald-500 mt-0.5">Active</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold uppercase text-gray-400">Joined</p>
                                <p class="font-bold text-gray-700 dark:text-gray-300 mt-0.5">{{ $user->created_at->format('M Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content Forms -->
            <div class="lg:col-span-3 space-y-6">
                <!-- Update Info -->
                <div class="bg-white dark:bg-[#121826] rounded-2xl shadow-xs p-6 sm:p-8 border border-gray-200/80 dark:border-white/5">
                    @include('profile.partials.update-profile-information-form')
                </div>

                <!-- Update Password -->
                <div class="bg-white dark:bg-[#121826] rounded-2xl shadow-xs p-6 sm:p-8 border border-gray-200/80 dark:border-white/5">
                    @include('profile.partials.update-password-form')
                </div>

                <!-- Delete Account -->
                <div class="p-6 sm:p-8 bg-rose-500/5 dark:bg-rose-500/[0.03] rounded-2xl border border-rose-500/20 shadow-xs">
                    <div class="max-w-xl">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
