<x-app-layout>
    <div class="space-y-6">
        <div class="animate-fade-in">
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white font-display tracking-tight">{{ __('Users Management') }}</h1>
            <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">Manage user roles and system access</p>
        </div>

        <div class="bg-white dark:bg-[#121826] rounded-2xl shadow-xs border border-gray-200/80 dark:border-white/5 overflow-hidden animate-slide-up">
            @if($users->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50/80 dark:bg-white/[0.02] border-b border-gray-100 dark:border-white/5">
                            <tr>
                                <th class="px-6 py-3.5 text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('Name') }}</th>
                                <th class="px-6 py-3.5 text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('Email') }}</th>
                                <th class="px-6 py-3.5 text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('Role') }}</th>
                                <th class="px-6 py-3.5 text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('Joined') }}</th>
                                <th class="px-6 py-3.5 text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider text-right">{{ __('Change Role') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                            @foreach($users as $user)
                            <tr class="hover:bg-gray-50/50 dark:hover:bg-white/[0.02] transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div class="h-9 w-9 bg-amber-400/20 text-amber-600 dark:text-amber-400 font-bold rounded-xl flex items-center justify-center text-sm">
                                            {{ substr($user->name, 0, 1) }}
                                        </div>
                                        <span class="text-sm font-bold text-gray-900 dark:text-white">{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{ $user->email }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2.5 py-1 text-xs font-bold rounded-lg
                                        @if($user->role == 'admin') bg-rose-500/10 text-rose-600 dark:text-rose-400 border border-rose-500/20
                                        @elseif($user->role == 'top-leader') bg-purple-500/10 text-purple-600 dark:text-purple-400 border border-purple-500/20
                                        @elseif($user->role == 'leader') bg-blue-500/10 text-blue-600 dark:text-blue-400 border border-blue-500/20
                                        @elseif(in_array($user->role, ['treasurer', 'regional-treasurer'])) bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20
                                        @else bg-gray-500/10 text-gray-600 dark:text-gray-400 border border-gray-500/20
                                        @endif">
                                        {{ ucfirst(str_replace('-', ' ', $user->role)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{ $user->created_at->format('M d, Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <form method="POST" action="{{ route('users.updateRole', $user) }}" class="inline">
                                        @csrf
                                        @method('POST')
                                        <select name="role" onchange="this.form.submit()" class="text-xs bg-gray-50 dark:bg-white/[0.04] border border-gray-200 dark:border-white/10 text-gray-700 dark:text-gray-200 rounded-xl focus:ring-2 focus:ring-amber-400/20 focus:border-amber-400 py-1.5 px-3">
                                            <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User</option>
                                            <option value="leader" {{ $user->role == 'leader' ? 'selected' : '' }}>Leader</option>
                                            <option value="top-leader" {{ $user->role == 'top-leader' ? 'selected' : '' }}>Top Leader</option>
                                            <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                        </select>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($users->hasPages())
                <div class="px-6 py-4 bg-gray-50/50 dark:bg-white/[0.02] border-t border-gray-100 dark:border-white/5">
                    {{ $users->links() }}
                </div>
                @endif
            @else
                <div class="text-center py-16">
                    <svg class="mx-auto h-12 w-12 text-gray-300 dark:text-gray-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                    </svg>
                    <h3 class="mt-2 text-base font-bold text-gray-900 dark:text-white">No users found</h3>
                    <p class="mt-1 text-sm text-gray-500">Users will appear here once they register.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
