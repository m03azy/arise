<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\LoanRepayment;
use App\Models\Member;
use App\Models\Transaction;
use App\Mail\LoanRepaymentMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class LoanRepaymentController extends Controller
{
    /**
     * Display a listing of loan repayments.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = LoanRepayment::with(['loan', 'user', 'recorder']);

        // Filter based on user role
        if ($user->role === 'user') {
            $query->where('user_id', $user->id);
        } elseif ($user->role === 'leader') {
            $query->whereHas('user.member', function ($q) use ($user) {
                $q->where('leader_id', $user->id);
            });
        } elseif ($user->role === 'regional-treasurer' && $user->region) {
            $query->whereHas('user', function ($q) use ($user) {
                $q->where('region', $user->region);
            });
        } elseif (in_array($user->role, ['top-leader', 'admin']) && session('selected_region')) {
            $region = session('selected_region');
            $query->whereHas('user', function ($q) use ($region) {
                $q->where('region', $region);
            });
        }

        // Search by user name or reference
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('reference_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by payment method
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        $repayments = $query->latest('payment_date')->paginate(15);

        return view('loans.repayments_index', compact('repayments'));
    }

    /**
     * Show the form for creating a new loan repayment.
     */
    public function create(Loan $loan)
    {
        $this->authorizeRepaymentAccess($loan);

        // Apply any due penalties in real-time
        \App\Services\LoanPenaltyService::applyPenaltiesForLoan($loan);

        if (!$loan->isPaid()) {
            return redirect()->route('loans.show', $loan)
                ->with('error', 'Repayments can only be made on disbursed loans.');
        }

        if ($loan->isFullyRepaid()) {
            return redirect()->route('loans.show', $loan)
                ->with('info', 'This loan has already been fully repaid.');
        }

        $loan->load(['user', 'repayments.recorder', 'penalties']);

        return view('loans.repay', compact('loan'));
    }

    /**
     * Store a newly created loan repayment in storage.
     */
    public function store(Request $request, Loan $loan)
    {
        $this->authorizeRepaymentAccess($loan);

        // Apply any due penalties in real-time
        \App\Services\LoanPenaltyService::applyPenaltiesForLoan($loan);

        if (!$loan->isPaid()) {
            return redirect()->route('loans.show', $loan)
                ->with('error', 'Repayments can only be made on disbursed loans.');
        }

        $remainingBalance = $loan->remaining_balance;
        if ($remainingBalance <= 0) {
            return redirect()->route('loans.show', $loan)
                ->with('info', 'This loan is already fully repaid.');
        }

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1', 'max:' . $remainingBalance],
            'payment_date' => ['required', 'date'],
            'payment_method' => ['required', 'in:mpesa,cash,bank_transfer,mobile_money,cheque'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'amount.max' => 'The repayment amount cannot exceed the outstanding balance of TZS ' . number_format($remainingBalance, 0) . '.',
        ]);

        try {
            DB::beginTransaction();

            // 1. Create the LoanRepayment record
            $repayment = LoanRepayment::create([
                'loan_id' => $loan->id,
                'user_id' => $loan->user_id,
                'amount' => $validated['amount'],
                'payment_date' => $validated['payment_date'],
                'payment_method' => $validated['payment_method'],
                'reference_number' => $validated['reference_number'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'recorded_by' => auth()->id(),
                'status' => 'completed',
            ]);

            // 2. Synchronize with Master Transactions Ledger if member profile exists
            $borrower = $loan->user ?? User::find($loan->user_id);
            $member = $borrower?->member ?? ($borrower?->phone ? Member::where('phone', $borrower->phone)->first() : null);
            if ($member) {
                Transaction::create([
                    'member_id' => $member->id,
                    'transaction_reference' => 'LRP-' . time() . rand(100, 999),
                    'transaction_type' => 'loan_payment',
                    'amount' => $validated['amount'],
                    'balance_before' => $member->current_balance ?? 0,
                    'balance_after' => $member->current_balance ?? 0,
                    'payment_method' => $validated['payment_method'],
                    'mpesa_receipt' => $validated['reference_number'] ?? null,
                    'description' => 'Loan Repayment for Loan #' . $loan->id . (!empty($validated['notes']) ? ' - ' . $validated['notes'] : ''),
                    'transaction_date' => $validated['payment_date'],
                    'recorded_by' => auth()->id(),
                    'reversed' => false,
                ]);
            }

            DB::commit();

            // 3. Send email receipt to user
            if ($loan->user && $loan->user->email) {
                try {
                    Mail::to($loan->user->email)->send(new LoanRepaymentMail($repayment));
                } catch (\Exception $e) {
                    Log::warning('Failed to send loan repayment confirmation email: ' . $e->getMessage());
                }
            }

            $formattedAmount = 'TZS ' . number_format($validated['amount'], 0);
            $newRemaining = 'TZS ' . number_format($loan->fresh()->remaining_balance, 0);

            return redirect()->route('loans.show', $loan)
                ->with('success', "Loan repayment of {$formattedAmount} recorded successfully! Remaining balance: {$newRemaining}");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Error recording loan repayment: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified loan repayment (admins & treasurers only).
     */
    public function destroy(LoanRepayment $repayment)
    {
        $user = auth()->user();
        if (!in_array($user->role, ['admin', 'top-leader', 'treasurer'])) {
            abort(403, 'Unauthorized action.');
        }

        $loan = $repayment->loan;
        $repayment->delete();

        return redirect()->route('loans.show', $loan)
            ->with('success', 'Loan repayment deleted successfully.');
    }

    /**
     * Authorize user access to loan repayment.
     */
    private function authorizeRepaymentAccess(Loan $loan): void
    {
        $user = auth()->user();

        // The borrower can access their own loan
        if ($loan->user_id === $user->id) {
            return;
        }

        // Leader can access their assigned members' loans
        if ($user->role === 'leader') {
            $member = $loan->user->member;
            if ($member && $member->leader_id === $user->id) {
                return;
            }
        }

        // Regional treasurer can access loans in their region
        if ($user->role === 'regional-treasurer') {
            if ($loan->user->region === $user->region) {
                return;
            }
        }

        // Top leaders, treasurers, and admins can access
        if (in_array($user->role, ['top-leader', 'admin', 'treasurer'])) {
            return;
        }

        abort(403, 'Unauthorized action.');
    }
}
