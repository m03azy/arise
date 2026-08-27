@extends('layouts.pdf')

@section('title', 'Financial Report - ' . now()->format('d M Y'))

@section('content')
    <div style="margin-top: 10px;">
        <h2 class="text-primary" style="margin-bottom: 5px;">Financial Activity Report</h2>
        <div style="font-size: 10px; color: #6b7280; margin-bottom: 20px;">
            Period: 
            <span class="font-bold text-primary">
                @switch($period)
                    @case('day') Last Day @break
                    @case('week') Last Week @break
                    @case('month') Last Month @break
                    @case('three_months') Last Three Months @break
                    @case('six_months') Last Six Months @break
                    @case('year') Last Year @break
                    @default Last Month
                @endswitch
            </span>
            | Generated on: {{ now()->format('d M Y, H:i') }}
        </div>
    </div>

    @php
        $totalTransactions = $transactions->count();
        $totalAmount = $transactions->sum('amount');
        $activeMembers = $members->where('status', 'active')->count();
    @endphp

    <table style="margin-bottom: 30px;">
        <tr>
            <td style="width: 33%; border: none; padding: 0 10px 0 0;">
                <div class="summary-card">
                    <div style="font-size: 9px; color: #6b7280; text-transform: uppercase;">Total Transactions</div>
                    <div style="font-size: 16px; font-weight: bold; color: #111827;">{{ $totalTransactions }}</div>
                </div>
            </td>
            <td style="width: 33%; border: none; padding: 0 10px;">
                <div class="summary-card" style="border-left-color: #10b981;">
                    <div style="font-size: 9px; color: #6b7280; text-transform: uppercase;">Total Volume</div>
                    <div style="font-size: 16px; font-weight: bold; color: #059669;">TSH {{ number_format($totalAmount) }}</div>
                </div>
            </td>
            <td style="width: 33%; border: none; padding: 0 0 0 10px;">
                <div class="summary-card" style="border-left-color: #f59e0b;">
                    <div style="font-size: 9px; color: #6b7280; text-transform: uppercase;">Active Members</div>
                    <div style="font-size: 16px; font-weight: bold; color: #d97706;">{{ $activeMembers }}</div>
                </div>
            </td>
        </tr>
    </table>

    <h3 class="text-primary" style="border-left: 3px solid #f59e0b; padding-left: 10px; margin-bottom: 10px;">Recent Transactions</h3>
    <table>
        <thead>
            <tr>
                <th>Reference</th>
                <th>Member</th>
                <th>Type</th>
                <th class="text-right">Amount (TZS)</th>
                <th>Method</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $transaction)
            <tr>
                <td style="font-family: monospace; font-size: 9px; color: #4b5563;">{{ $transaction->transaction_reference ?? 'TXN-'.$transaction->id }}</td>
                <td>
                    <div class="font-bold">{{ $transaction->member->name }}</div>
                    <div style="font-size: 9px; color: #6b7280;">{{ $transaction->member->phone }}</div>
                </td>
                <td>
                    <span class="status-badge {{ in_array($transaction->transaction_type, ['contribution', 'dividend']) ? 'status-active' : 'status-inactive' }}" style="background-color: {{ in_array($transaction->transaction_type, ['contribution', 'dividend']) ? '#d1fae5' : '#dbeafe' }}; color: {{ in_array($transaction->transaction_type, ['contribution', 'dividend']) ? '#065f46' : '#1e40af' }};">
                        {{ ucfirst(str_replace('_', ' ', $transaction->transaction_type)) }}
                    </span>
                </td>
                <td class="text-right font-bold {{ in_array($transaction->transaction_type, ['contribution', 'dividend']) ? 'text-primary' : '' }}">
                    {{ number_format($transaction->amount) }}
                </td>
                <td style="font-size: 10px; color: #6b7280;">{{ ucfirst($transaction->payment_method) }}</td>
                <td>{{ $transaction->created_at->format('d M Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="page-break-before: always;"></div>

    <h3 class="text-primary" style="border-left: 3px solid #f59e0b; padding-left: 10px; margin: 30px 0 10px 0;">Member Directory</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Member Name</th>
                <th>Phone Number</th>
                <th>Join Date</th>
                <th class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($members as $member)
            <tr>
                <td class="font-bold">{{ $member->member_number }}</td>
                <td>{{ $member->name }}</td>
                <td>{{ $member->phone }}</td>
                <td>{{ $member->join_date->format('d M Y') }}</td>
                <td class="text-center">
                    <span class="status-badge {{ $member->status == 'active' ? 'status-active' : 'status-inactive' }}">
                        {{ ucfirst($member->status) }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection
