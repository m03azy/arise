<?php

namespace App\Mail;

use App\Models\LoanRepayment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LoanRepaymentMail extends Mailable
{
    use Queueable, SerializesModels;

    public $repayment;
    public $loan;

    public function __construct(LoanRepayment $repayment)
    {
        $this->repayment = $repayment;
        $this->loan = $repayment->loan;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Loan Repayment Confirmation - TZS ' . number_format($this->repayment->amount, 0),
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.loan-repayment',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
