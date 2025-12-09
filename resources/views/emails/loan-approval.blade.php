<x-mail::message>
# Loan Application {{ $isLeaderApproval ? 'Approved by Leader' : 'Fully Approved' }} ✅

Dear {{ $loan->user->name }},

Great news! Your loan application has been {{ $isLeaderApproval ? 'approved by your leader' : 'fully approved and is ready for disbursement' }}.

## Loan Details

- **Amount**: TZS {{ number_format($loan->amount, 0) }}
- **Purpose**: {{ $loan->purpose }}
- **Approved By**: {{ $approverName }}
- **Approval Date**: {{ now()->format('F d, Y') }}

@if($isLeaderApproval)
Your loan application is now awaiting final approval from the top leader.
@else
Your loan has been fully approved! The funds will be disbursed shortly.
@endif

<x-mail::button :url="url('/loans/' . $loan->id)">
View Loan Details
</x-mail::button>

Thank you for being a valued member of ARISE Family!

Best regards,<br>
**ARISE Family Management**
</x-mail::message>
