<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Transaction Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-start mb-8 border-b border-gray-200 dark:border-gray-700 pb-6">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400 uppercase tracking-wider font-semibold mb-1">{{ __('Reference Number') }}</p>
                            <h3 class="text-2xl font-mono font-bold text-gray-900 dark:text-white">{{ $transaction->transaction_reference }}</h3>
                        </div>
                        <div class="text-right">
                            <span class="px-3 py-1 rounded-full text-sm font-semibold 
                                {{ in_array($transaction->transaction_type, ['contribution', 'dividend']) ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }}">
                                {{ ucfirst(str_replace('_', ' ', $transaction->transaction_type)) }}
                            </span>
                            @if($transaction->reversed)
                                <div class="mt-2 text-xs font-bold text-red-600 uppercase">{{ __('Reversed') }}</div>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                        <div>
                            <h4 class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase mb-4">{{ __('Member Information') }}</h4>
                            <div class="space-y-3">
                                <div>
                                    <p class="text-sm text-gray-500">{{ __('Name') }}</p>
                                    <p class="font-medium">{{ $transaction->member->name }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">{{ __('Phone') }}</p>
                                    <p class="font-medium">{{ $transaction->member->phone }}</p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase mb-4">{{ __('Transaction Info') }}</h4>
                            <div class="space-y-3">
                                <div>
                                    <p class="text-sm text-gray-500">{{ __('Date') }}</p>
                                    <p class="font-medium">{{ $transaction->transaction_date->format('d M Y') }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">{{ __('Payment Method') }}</p>
                                    <p class="font-medium">{{ ucfirst($transaction->payment_method) }}</p>
                                    @if($transaction->mpesa_receipt)
                                        <p class="text-xs text-gray-500 mt-1 italic">{{ __('Receipt:') }} {{ $transaction->mpesa_receipt }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 dark:bg-gray-750 rounded-xl p-6 mb-8 border border-gray-100 dark:border-gray-700">
                        <div class="flex justify-between items-center mb-4">
                            <p class="text-gray-600 dark:text-gray-400">{{ __('Amount') }}</p>
                            <p class="text-2xl font-bold {{ in_array($transaction->transaction_type, ['contribution', 'dividend']) ? 'text-green-600' : 'text-blue-600' }}">
                                TZS {{ number_format($transaction->amount) }}
                            </p>
                        </div>
                        <div class="flex justify-between items-center text-sm border-t border-gray-200 dark:border-gray-600 pt-4 mt-4">
                            <div class="text-center flex-1 border-r border-gray-200 dark:border-gray-600 px-4">
                                <p class="text-gray-500 mb-1">{{ __('Balance Before') }}</p>
                                <p class="font-semibold">{{ number_format($transaction->balance_before) }}</p>
                            </div>
                            <div class="text-center flex-1 px-4">
                                <p class="text-gray-500 mb-1">{{ __('Balance After') }}</p>
                                <p class="font-semibold">{{ number_format($transaction->balance_after) }}</p>
                            </div>
                        </div>
                    </div>

                    @if($transaction->description)
                        <div class="mb-8">
                            <h4 class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase mb-2">{{ __('Description') }}</h4>
                            <p class="text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-750 p-4 rounded-lg border border-gray-100 dark:border-gray-700 italic">
                                "{{ $transaction->description }}"
                            </p>
                        </div>
                    @endif

                    <div class="flex justify-between items-center text-xs text-gray-500 dark:text-gray-400 pt-6 border-t border-gray-200 dark:border-gray-700">
                        <p>{{ __('Recorded by:') }} {{ $transaction->recorder->name ?? 'System' }} {{ __('on') }} {{ $transaction->created_at->format('d M Y, H:i') }}</p>
                        <div class="flex items-center space-x-4">
                            @if(!$transaction->reversed && in_array(auth()->user()->role, ['admin', 'top-leader', 'leader']))
                                <form action="{{ route('transactions.reverse', $transaction->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-indigo-600 hover:text-indigo-800 font-semibold" onclick="return confirm('Are you sure you want to reverse this transaction?')">
                                        {{ __('Reverse') }}
                                    </button>
                                </form>
                            @endif
                            @if(in_array(auth()->user()->role, ['admin', 'top-leader']))
                                <form action="{{ route('transactions.destroy', $transaction->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-semibold" onclick="return confirm('Are you sure you want to permanently delete this transaction? This will also adjust the member balance.')">
                                        {{ __('Delete') }}
                                    </button>
                                </form>
                            @endif
                            <a href="{{ route('transactions.index') }}" class="text-gray-600 hover:underline font-semibold">{{ __('Back to List') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
