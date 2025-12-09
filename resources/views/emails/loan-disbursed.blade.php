<x-mail::message>
# Loan Funds Disbursed 💰

Dear {{ $loan->user->name }},

Great news! Your loan funds have been disbursed.

## Disbursement Details

- **Amount**: TZS {{ number_format($loan->payment_amount, 0) }}
- **Payment Method**: {{ ucfirst(str_replace('_', ' ', $loan->payment_method)) }}
- **Disbursed By**: {{ $loan->disburser->name }}
- **Date**: {{ $loan->disbursed_at->format('F d, Y') }}

The funds should be available in your account shortly.

<x-mail::button :url="url('/loans/' . $loan->id)">
View Loan Details
</x-mail::button>

Thank you for choosing ARISE Family!

Best regards,<br>
**ARISE Family Management**
</x-mail::message>
