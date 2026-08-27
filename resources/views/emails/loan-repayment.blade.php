<x-mail::message>
# Loan Repayment Received ✅

Dear {{ $repayment->user->name }},

We have received and recorded your loan repayment. Thank you for your commitment!

## Repayment Details

- **Amount Paid**: TZS {{ number_format($repayment->amount, 0) }}
- **Payment Date**: {{ $repayment->payment_date->format('F d, Y') }}
- **Payment Method**: {{ $repayment->payment_method_name }}
@if($repayment->reference_number)
- **Reference / Receipt**: `{{ $repayment->reference_number }}`
@endif
@if($repayment->recorder)
- **Recorded By**: {{ $repayment->recorder->name }}
@endif

## Updated Loan Status

- **Disbursed Principal**: TZS {{ number_format($loan->disbursed_amount, 0) }}
- **Total Repaid to Date**: TZS {{ number_format($loan->total_paid, 0) }}
- **Remaining Balance**: **TZS {{ number_format($loan->remaining_balance, 0) }}**
- **Repayment Progress**: {{ $loan->repayment_progress_percentage }}%

@if($loan->isFullyRepaid())
> 🎉 **Congratulations!** Your loan has been fully repaid.
@endif

<x-mail::button :url="url('/loans/' . $loan->id)">
View Loan Details & History
</x-mail::button>

Thank you for being a valued member of ARISE Family!

Best regards,<br>
**ARISE Family Management**
</x-mail::message>
