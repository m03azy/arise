@extends('layouts.pdf')

@section('title', 'Loan Portfolio Report - ' . now()->format('d M Y'))

@section('content')
    <div style="margin-top: 10px;">
        <h2 class="text-primary" style="margin-bottom: 5px;">Loan Portfolio Report</h2>
        <div style="font-size: 10px; color: #6b7280; margin-bottom: 20px;">
            Consolidated Loan Analysis | As of: <span class="font-bold">{{ $generatedDate }}</span>
        </div>
    </div>

    <table style="margin-bottom: 30px;">
        <tr>
            <td style="width: 33%; border: none; padding: 0 10px 0 0;">
                <div class="summary-card">
                    <div style="font-size: 9px; color: #6b7280; text-transform: uppercase;">Total Loans Value</div>
                    <div style="font-size: 16px; font-weight: bold; color: #4f46e5;">TSH {{ number_format($totalLoans) }}</div>
                </div>
            </td>
            <td style="width: 33%; border: none; padding: 0 10px;">
                <div class="summary-card" style="border-left-color: #10b981;">
                    <div style="font-size: 9px; color: #6b7280; text-transform: uppercase;">Total Disbursed</div>
                    <div style="font-size: 16px; font-weight: bold; color: #059669;">TSH {{ number_format($disbursedLoans) }}</div>
                </div>
            </td>
            <td style="width: 33%; border: none; padding: 0 0 0 10px;">
                <div class="summary-card" style="border-left-color: #f59e0b;">
                    <div style="font-size: 9px; color: #6b7280; text-transform: uppercase;">Pending Review</div>
                    <div style="font-size: 16px; font-weight: bold; color: #d97706;">{{ $pendingLoans }} Units</div>
                </div>
            </td>
        </tr>
    </table>

    <h3 class="text-primary" style="border-left: 3px solid #f59e0b; padding-left: 10px; margin-bottom: 10px;">Loan Portfolio Details</h3>
    <table>
        <thead>
            <tr>
                <th>Applicant</th>
                <th>Status</th>
                <th class="text-right">Principal (TZS)</th>
                <th class="text-right">Repayment (TZS)</th>
                <th>Requested Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($loans as $loan)
            <tr>
                <td>
                    <div class="font-bold">{{ $loan->user->name ?? 'Unknown' }}</div>
                    <div style="font-size: 9px; color: #6b7280;">ID: {{ $loan->user_id }}</div>
                </td>
                <td>
                    <span class="status-badge" style="background-color: 
                        {{ $loan->status == 'approved' ? '#d1fae5' : ($loan->status == 'rejected' ? '#fee2e2' : '#fef3c7') }}; 
                        color: {{ $loan->status == 'approved' ? '#065f46' : ($loan->status == 'rejected' ? '#991b1b' : '#92400e') }};">
                        {{ ucfirst(str_replace('_', ' ', $loan->status)) }}
                    </span>
                </td>
                <td class="text-right font-bold">{{ number_format($loan->amount) }}</td>
                <td class="text-right text-primary font-bold">{{ number_format($loan->payment_amount ?? 0) }}</td>
                <td>{{ $loan->created_at->format('d M Y') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center" style="padding: 30px; color: #6b7280;">No loan records found in the system.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 30px; padding: 15px; background-color: #fffbeb; border: 1px solid #fde68a; border-radius: 8px; font-size: 10px; color: #92400e;">
        <h4 style="margin-top: 0;">Portfolio Performance Disclaimer</h4>
        <p>This report represents the current state of the Arise Family loan portfolio. Disbursed amounts include all payments successfully processed through the system. Pending reviews are subject to change based on leader and top-leader approval workflows.</p>
    </div>
@endsection
