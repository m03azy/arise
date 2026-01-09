<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-crextio-text leading-tight uppercase tracking-tight">
            {{ __('Issue Penalty') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50/50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-8">
                <a href="{{ route('penalties.index') }}" class="text-xs font-black text-crextio-muted hover:text-crextio-text transition-colors flex items-center uppercase tracking-widest group">
                    <svg class="w-4 h-4 mr-2 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Registry
                </a>
                <h1 class="text-3xl font-black text-crextio-text font-display mt-4">Manual <span class="text-orange-500">Correction</span></h1>
                <p class="text-crextio-muted font-bold uppercase text-xs tracking-widest mt-1">Issue a new penalty to a member for compliance issues</p>
            </div>

            <div class="glass rounded-[2rem] shadow-soft p-10 border border-white/40 bg-white/50 animate-slide-up">
                <form method="POST" action="{{ route('penalties.store') }}">
                    @csrf

                    <!-- Member Selection -->
                    <div class="mb-8">
                        <label for="member_id" class="block text-xs font-black text-crextio-muted uppercase tracking-widest mb-3">Target Member</label>
                        <div class="relative">
                            <select name="member_id" id="member_id" class="w-full pl-4 pr-10 py-4 bg-white border-2 border-gray-100 rounded-2xl focus:border-crextio-text focus:ring-0 transition-all appearance-none font-bold text-crextio-text shadow-sm" required>
                                <option value="">Select a member...</option>
                                @foreach($members as $member)
                                    <option value="{{ $member->id }}" {{ (isset($selectedMember) && $selectedMember->id == $member->id) ? 'selected' : '' }}>
                                        {{ $member->name }} ({{ $member->church }})
                                    </option>
                                @endforeach
                            </select>
                            <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-crextio-muted">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>
                        <x-input-error :messages="$errors->get('member_id')" class="mt-2" />
                    </div>

                    <!-- Penalty Amount -->
                    <div class="mb-8">
                        <label for="amount" class="block text-xs font-black text-crextio-muted uppercase tracking-widest mb-3">Penalty Amount (TZS)</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-crextio-muted font-bold">TZS</span>
                            <input type="number" name="amount" id="amount" class="w-full pl-14 pr-4 py-4 bg-white border-2 border-gray-100 rounded-2xl focus:border-crextio-text focus:ring-0 transition-all font-bold text-crextio-text shadow-sm" placeholder="0" required>
                        </div>
                        <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                    </div>

                    <!-- Reason -->
                    <div class="mb-10">
                        <label for="reason" class="block text-xs font-black text-crextio-muted uppercase tracking-widest mb-3">Compliance Violation Reason</label>
                        <textarea name="reason" id="reason" rows="3" class="w-full px-4 py-4 bg-white border-2 border-gray-100 rounded-2xl focus:border-crextio-text focus:ring-0 transition-all font-bold text-crextio-text shadow-sm" placeholder="Late contribution, missing meeting, etc..." required></textarea>
                        <x-input-error :messages="$errors->get('reason')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end">
                        <button type="submit" class="w-full py-4 bg-crextio-text hover:bg-black text-white font-black rounded-2xl transition-all shadow-glow hover:shadow-glow-lg uppercase tracking-[0.2em] transform active:scale-95">
                            Issue Correction Manifest
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
