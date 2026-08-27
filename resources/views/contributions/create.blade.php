<x-app-layout>
    <div class="max-w-4xl mx-auto space-y-6">
        <div class="animate-fade-in">
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white font-display tracking-tight">{{ __('Record New Contribution') }}</h1>
            <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">Fill in the details below to record a member's contribution.</p>
        </div>

        <div class="bg-white dark:bg-[#121826] rounded-2xl shadow-xs border border-gray-200/80 dark:border-white/5 p-6 sm:p-8 animate-slide-up">
            <form method="POST" action="{{ route('contributions.store') }}" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Member Selection -->
                    <div class="col-span-2">
                        <label for="member_id" class="block text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-gray-400 mb-1.5">{{ __('Select Member') }}</label>
                        <select name="member_id" id="member_id" required class="w-full px-4 py-2.5 bg-gray-50 dark:bg-[#1A2234] border border-gray-200 dark:border-white/10 rounded-xl text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-amber-400/20 focus:border-amber-400 transition-all">
                            <option value="" class="bg-white dark:bg-[#1A2234] text-gray-700 dark:text-gray-300">-- Search and Select Member --</option>
                            @foreach($members as $member)
                                <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }} class="bg-white dark:bg-[#1A2234] text-gray-900 dark:text-white">
                                    {{ $member->name }} ({{ $member->phone }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('member_id')" class="mt-2" />

                        <!-- Member Details Container -->
                        <div id="member_details" class="hidden mt-3 p-4 bg-amber-500/10 dark:bg-amber-400/[0.05] border border-amber-500/20 rounded-xl">
                            <div class="grid grid-cols-2 gap-4 text-xs">
                                <div>
                                    <span class="text-gray-500 dark:text-gray-400 block mb-1">Email Address:</span>
                                    <span id="member_email" class="font-bold text-gray-900 dark:text-white"></span>
                                </div>
                                <div>
                                    <span class="text-gray-500 dark:text-gray-400 block mb-1">Current Share Capital:</span>
                                    <span id="member_share" class="font-bold text-amber-500"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Amount -->
                    <div>
                        <label for="amount" class="block text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-gray-400 mb-1.5">{{ __('Amount (TZS)') }}</label>
                        <div class="relative">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs font-bold">TZS</span>
                            <input type="number" name="amount" id="amount" value="{{ old('amount', 1000) }}" required min="0" step="100"
                                   class="w-full pl-12 pr-4 py-2.5 bg-gray-50 dark:bg-white/[0.04] border border-gray-200 dark:border-white/10 rounded-xl text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-amber-400/20 focus:border-amber-400 transition-all">
                        </div>
                        <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                    </div>

                    <!-- Contribution Type -->
                    <div>
                        <label for="contribution_type" class="block text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-gray-400 mb-1.5">{{ __('Contribution Type') }}</label>
                        <select name="contribution_type" id="contribution_type" required class="w-full px-4 py-2.5 bg-gray-50 dark:bg-[#1A2234] border border-gray-200 dark:border-white/10 rounded-xl text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-amber-400/20 focus:border-amber-400 transition-all">
                            <option value="social" {{ old('contribution_type') == 'social' ? 'selected' : '' }} class="bg-white dark:bg-[#1A2234] text-gray-900 dark:text-white">Social Contribution</option>
                            <option value="share" {{ old('contribution_type') == 'share' ? 'selected' : '' }} class="bg-white dark:bg-[#1A2234] text-gray-900 dark:text-white">Share Capital</option>
                            <option value="penalty" {{ old('contribution_type') == 'penalty' ? 'selected' : '' }} class="bg-white dark:bg-[#1A2234] text-gray-900 dark:text-white">Penalty</option>
                        </select>
                        <x-input-error :messages="$errors->get('contribution_type')" class="mt-2" />
                    </div>

                    <!-- Transaction ID / Receipt No -->
                    <div>
                        <label for="transaction_id" class="block text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-gray-400 mb-1.5">{{ __('Transaction ID / Receipt No') }}</label>
                        <input type="text" name="transaction_id" id="transaction_id" value="{{ old('transaction_id') }}" required placeholder="e.g. SIK123456"
                               class="w-full px-4 py-2.5 bg-gray-50 dark:bg-white/[0.04] border border-gray-200 dark:border-white/10 rounded-xl text-gray-900 dark:text-white placeholder-gray-400 text-sm focus:ring-2 focus:ring-amber-400/20 focus:border-amber-400 transition-all">
                        <x-input-error :messages="$errors->get('transaction_id')" class="mt-2" />
                    </div>

                    <!-- Contribution Date -->
                    <div>
                        <label for="contribution_date" class="block text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-gray-400 mb-1.5">{{ __('Date of Contribution') }}</label>
                        <input type="date" name="contribution_date" id="contribution_date" value="{{ old('contribution_date', date('Y-m-d')) }}" required
                               class="w-full px-4 py-2.5 bg-gray-50 dark:bg-white/[0.04] border border-gray-200 dark:border-white/10 rounded-xl text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-amber-400/20 focus:border-amber-400 transition-all">
                        <x-input-error :messages="$errors->get('contribution_date')" class="mt-2" />
                    </div>

                    <!-- Payment Method -->
                    <div>
                        <label for="payment_method" class="block text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-gray-400 mb-1.5">{{ __('Payment Method') }}</label>
                        <select name="payment_method" id="payment_method" required class="w-full px-4 py-2.5 bg-gray-50 dark:bg-[#1A2234] border border-gray-200 dark:border-white/10 rounded-xl text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-amber-400/20 focus:border-amber-400 transition-all">
                            <option value="mpesa" {{ old('payment_method') == 'mpesa' ? 'selected' : '' }} class="bg-white dark:bg-[#1A2234] text-gray-900 dark:text-white">M-Pesa</option>
                            <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }} class="bg-white dark:bg-[#1A2234] text-gray-900 dark:text-white">Cash</option>
                            <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }} class="bg-white dark:bg-[#1A2234] text-gray-900 dark:text-white">Bank Transfer</option>
                            <option value="cheque" {{ old('payment_method') == 'cheque' ? 'selected' : '' }} class="bg-white dark:bg-[#1A2234] text-gray-900 dark:text-white">Cheque</option>
                        </select>
                        <x-input-error :messages="$errors->get('payment_method')" class="mt-2" />
                    </div>

                    <!-- Description -->
                    <div class="col-span-2">
                        <label for="description" class="block text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-gray-400 mb-1.5">{{ __('Notes / Description (Optional)') }}</label>
                        <textarea name="description" id="description" rows="3" 
                                  class="w-full px-4 py-2.5 bg-gray-50 dark:bg-white/[0.04] border border-gray-200 dark:border-white/10 rounded-xl text-gray-900 dark:text-white placeholder-gray-400 text-sm focus:ring-2 focus:ring-amber-400/20 focus:border-amber-400 transition-all"
                                  placeholder="Any additional information...">{{ old('description') }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>
                </div>

                <div class="flex items-center justify-end pt-4 border-t border-gray-100 dark:border-white/5 gap-3">
                    <a href="{{ route('contributions.index') }}" class="px-5 py-2.5 bg-gray-100 dark:bg-white/[0.05] hover:bg-gray-200 dark:hover:bg-white/[0.1] text-gray-700 dark:text-gray-300 font-bold rounded-xl transition-all text-sm">
                        {{ __('Cancel') }}
                    </a>
                    <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-300 hover:to-amber-400 text-gray-950 font-bold rounded-xl transition-all shadow-xs text-sm">
                        {{ __('Record Contribution') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        document.getElementById('member_id').addEventListener('change', function() {
            const memberId = this.value;
            const detailsContainer = document.getElementById('member_details');
            
            if (!memberId) {
                detailsContainer.classList.add('hidden');
                return;
            }

            fetch(`/members/${memberId}/details`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('member_email').textContent = data.email || 'N/A';
                    document.getElementById('member_share').textContent = new Intl.NumberFormat('en-TZ', { style: 'currency', currency: 'TZS' }).format(data.share_balance);
                    detailsContainer.classList.remove('hidden');
                })
                .catch(error => {
                    console.error('Error fetching member details:', error);
                    detailsContainer.classList.add('hidden');
                });
        });

        if (document.getElementById('member_id').value) {
            document.getElementById('member_id').dispatchEvent(new Event('change'));
        }
    </script>
    @endpush
</x-app-layout>
