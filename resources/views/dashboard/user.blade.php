@extends('layouts.app')

@section('content')
<div class="container py-12">
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <!-- Total Members -->
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="h-8 w-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                        Total Members
                    </dt>
                    <dd class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                        {{ $totalMembers }}
                    </dd>
                </div>
            </div>
        </div>

        <!-- Total Contributions -->
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="h-8 w-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                        Total Contributions
                    </dt>
                    <dd class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                        TZS {{ number_format($totalContributions) }}
                    </dd>
                </div>
            </div>
        </div>

        <!-- Recent Transactions Count -->
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="h-8 w-8 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                        Recent Transactions
                    </dt>
                    <dd class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                        {{ $recentTransactions->count() }}
                    </dd>
                </div>
            </div>
        </div>

        <!-- Monthly Contributions -->
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="h-8 w-8 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                        This Month
                    </dt>
                    <dd class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                        TZS {{ number_format($monthlyContributionsFull[date('n')] ?? 0) }}
                    </dd>
                </div>
            </div>
        </div>
    </div>

    <!-- Loan Requests -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">My Loan Requests</h3>
                <a href="{{ route('loans.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Request Loan
                </a>
            </div>
            <div class="space-y-3">
                @forelse($recentLoans ?? [] as $loan)
                <div class="flex items-center space-x-3">
                    <div class="flex-shrink-0">
                        <div class="h-8 w-8 bg-purple-500 rounded-full flex items-center justify-center">
                            <span class="text-white text-sm font-medium">L</span>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100 truncate">
                            TZS {{ number_format($loan->amount) }}
                        </p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            {{ $loan->purpose }}
                        </p>
                        <p class="text-xs text-gray-400 dark:text-gray-500">
                            {{ $loan->created_at->diffForHumans() }} - {{ ucfirst($loan->status) }}
                        </p>
                    </div>
                </div>
                @empty
                <p class="text-sm text-gray-500 dark:text-gray-400">No loan requests</p>
                @endforelse
            </div>
            <div class="mt-4">
                <a href="{{ route('loans.index') }}" class="text-blue-600 hover:text-blue-800">View All Loans</a>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Members -->
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Recent Members</h3>
            <div class="space-y-3">
                @forelse($recentMembers as $member)
                <div class="flex items-center space-x-3">
                    <div class="flex-shrink-0">
                        <div class="h-8 w-8 bg-blue-500 rounded-full flex items-center justify-center">
                            <span class="text-white text-sm font-medium">{{ substr($member->name, 0, 1) }}</span>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100 truncate">
                            {{ $member->name }}
                        </p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Joined {{ $member->created_at->diffForHumans() }}
                        </p>
                    </div>
                </div>
                @empty
                <p class="text-sm text-gray-500 dark:text-gray-400">No recent members</p>
                @endforelse
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Recent Transactions</h3>
                <a href="{{ route('transactions.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Add Transaction
                </a>
            </div>
            <div class="space-y-3">
                @forelse($recentTransactions as $transaction)
                <div class="flex items-center space-x-3">
                    <div class="flex-shrink-0">
                        <div class="h-8 w-8 bg-green-500 rounded-full flex items-center justify-center">
                            <span class="text-white text-sm font-medium">T</span>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100 truncate">
                            {{ $transaction->member->name ?? 'Unknown' }}
                        </p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            {{ ucfirst($transaction->transaction_type) }} - TZS {{ number_format($transaction->amount) }}
                        </p>
                        <p class="text-xs text-gray-400 dark:text-gray-500">
                            {{ $transaction->created_at->diffForHumans() }}
                        </p>
                    </div>
                </div>
                @empty
                <p class="text-sm text-gray-500 dark:text-gray-400">No recent transactions</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
