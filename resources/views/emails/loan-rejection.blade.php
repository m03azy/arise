<x-mail::message>
# Loan Application Update

Dear {{ $loan->user->name }},

We regret to inform you that your loan application has not been approved at this time.

## Loan Details

- **Amount Requested**: TZS {{ number_format($loan->amount, 0) }}
- **Purpose**: {{ $loan->purpose}}
- **Reviewed By**: {{ $rejectorName }}
- **Date**: {{ now()->format('F d, Y') }}

## Reason

{{ $reason }}

You may submit a new loan application in the future. If you have any questions, please contact your leader.

<x-mail::button :url="url('/loans')">
View My Loans
</x-mail::button>

Best regards,<br>
**ARISE Family Management**
</x-mail::message>
