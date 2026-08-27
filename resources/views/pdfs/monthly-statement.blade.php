@extends('layouts.pdf')

@section('title', 'Monthly Financial Statement - ' . $month)

@section('content')
    <div style="margin-top: 10px;">
        <h2 class="text-primary" style="margin-bottom: 5px;">Monthly Financial Statement</h2>
        <div style="font-size: 10px; color: #6b7280; margin-bottom: 20px;">
            Statement for: <span class="font-bold text-primary">{{ $month }}</span>
            | Generated on: {{ $generatedDate }}
        </div>
    </div>

    <table style="margin-bottom: 30px;">
        <tr>
            <td style="width: 50%; border: none; padding: 0 10px 0 0;">
                <div class="summary-card">
                    <div style="font-size: 9px; color: #6b7280; text-transform: uppercase;">Total Contributions</div>
                    <div style="font-size: 16px; font-weight: bold; color: #10b981;">TSH {{ number_format($totalContributions) }}</div>
                </div>
            </td>
            <td style="width: 50%; border: none; padding: 0 0 0 10px;">
                <div class="summary- card" style="border-left-color: #ef4444;">
                    <div style="font-size: 9px; color: #6b7280; text-transform: uppercase;">Total Loans Issued</div>
                    <div style="font-size: 16px; font-weight: bold; color: #dc2626;">TSH {{ number_format($totalLoans) }}</div>
                </div>
            </td>
        </tr>
    </table>

    <h3 class="text-primary" style="border-left: 3px solid #f59e0b; padding-left: 10px; margin-bottom: 10px;">Contribution Details</h3>
    <table>
        <thead>
            <tr>
                <th>Member</th>
                <th>Payment Method</th>
                <th>Date</th>
                <th class="text-right">Amount (TZS)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($contributions as $contribution)
            <tr>
                <td>{{ $contribution->member->name }}</td>
                <td>{{ ucfirst(str_replace('_', ' ', $contribution->payment_method)) }}</td>
                <td>{{ $contribution->contribution_date->format('d M Y') }}</td>
                <td class="text-right font-bold text-primary">{{ number_format($contribution->amount) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center" style="padding: 30px; color: #6b7280;">No contributions recorded for this month.</td>
            </tr>
            @endforelse
        </tbody>
        @if($contributions->count() > 0)
        <tfoot>
            <tr>
                <td colspan="3" class="text-right font-bold" style="background-color: #f9fafb;">Monthly Total:</td>
                <td class="text-right font-bold text-primary" style="background-color: #f9fafb; font-size: 14px;">TSH {{ number_format($totalContributions) }}</td>
            </tr>
        </tfoot>
        @endif
    </table>

    <div style="margin-top: 30px; padding: 15px; border: 1px dashed #4f46e5; border-radius: 8px; font-size: 10px; color: #4b5563;">
        <h4 style="margin-top: 0; color: #4f46e5;">Notes & Compliance</h4>
        <p>This report provides a consolidated view of all financial activities for the month of {{ $month }}. All records have been verified against the Arise Family digital ledger. For any discrepancies, please consult the system administrator.</p>
    </div>
@endsection
