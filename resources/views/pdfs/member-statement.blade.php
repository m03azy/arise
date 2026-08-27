@extends('layouts.pdf')

@section('title', 'Personal Statement - ' . $member->name)

@section('content')
    <div style="margin-top: 10px;">
        <h2 class="text-primary" style="margin-bottom: 5px;">Personal Contribution Statement</h2>
        <div style="font-size: 10px; color: #6b7280; margin-bottom: 20px;">
            Statement for: <span class="font-bold text-primary">{{ $member->name }}</span>
            | ID: <span class="font-bold">{{ $member->member_number }}</span>
            | Generated on: {{ $generatedDate }}
        </div>
    </div>

    <table style="margin-bottom: 30px;">
        <tr>
            <td style="width: 50%; border: none; padding: 0 10px 0 0;">
                <div class="summary-card">
                    <div style="font-size: 9px; color: #6b7280; text-transform: uppercase;">Total Contributions</div>
                    <div style="font-size: 16px; font-weight: bold; color: #4f46e5;">TSH {{ number_format($totalContributions) }}</div>
                </div>
            </td>
            <td style="width: 50%; border: none; padding: 0 0 0 10px;">
                <div class="summary-card" style="border-left-color: #10b981;">
                    <div style="font-size: 9px; color: #6b7280; text-transform: uppercase;">Activity Count</div>
                    <div style="font-size: 16px; font-weight: bold; color: #059669;">{{ $contributions->count() }} Records</div>
                </div>
            </td>
        </tr>
    </table>

    <div class="summary-card" style="border-left-color: #6b7280; background-color: #ffffff; border: 1px solid #e5e7eb; border-left-width: 4px;">
        <div style="font-size: 9px; color: #6b7280; text-transform: uppercase; margin-bottom: 5px;">Member Information</div>
        <table style="margin-top: 0; width: 100%;">
            <tr>
                <td style="border: none; padding: 2px 0; width: 100px; color: #6b7280;">Email:</td>
                <td style="border: none; padding: 2px 0;">{{ $member->email ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td style="border: none; padding: 2px 0; width: 100px; color: #6b7280;">Phone:</td>
                <td style="border: none; padding: 2px 0;">{{ $member->phone }}</td>
            </tr>
            <tr>
                <td style="border: none; padding: 2px 0; width: 100px; color: #6b7280;">Join Date:</td>
                <td style="border: none; padding: 2px 0;">{{ $member->join_date->format('d M Y') }}</td>
            </tr>
        </table>
    </div>

    <h3 class="text-primary" style="border-left: 3px solid #f59e0b; padding-left: 10px; margin: 20px 0 10px 0;">Contribution History</h3>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Payment Method</th>
                <th class="text-right">Amount (TZS)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($contributions as $contribution)
            <tr>
                <td>{{ $contribution->contribution_date->format('d M Y') }}</td>
                <td>{{ ucfirst(str_replace('_', ' ', $contribution->payment_method)) }}</td>
                <td class="text-right font-bold text-primary">{{ number_format($contribution->amount) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="text-center" style="padding: 30px; color: #6b7280;">No contribution records found for this member.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 30px; padding: 15px; background-color: #f9fafb; border-radius: 8px; font-size: 10px; color: #6b7280; text-align: center;">
        <p>This is a computer-generated statement. No signature is required.</p>
        <p>If you notice any discrepancies, please contact the Arise Family treasury department immediately.</p>
    </div>
@endsection
