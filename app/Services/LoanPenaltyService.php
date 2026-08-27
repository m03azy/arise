<?php

namespace App\Services;

use App\Models\Loan;
use App\Models\Member;
use App\Models\Penalty;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class LoanPenaltyService
{
    public const PENALTY_AMOUNT = 2000.00;

    /**
     * Apply overdue penalties for a specific loan.
     * Starts from the timestamp when confirmed by all leaders (approved_at).
     * Adds 2,000/- every 24 hours while the loan has an outstanding balance.
     *
     * @param Loan $loan
     * @return int Number of new penalties created
     */
    public static function applyPenaltiesForLoan(Loan $loan): int
    {
        // Must be confirmed by leaders (approved_at must exist)
        if (!$loan->approved_at) {
            return 0;
        }

        // If the loan is already fully settled, no further penalties accrue
        if ($loan->isFullyRepaid()) {
            return 0;
        }

        $now = now();
        if ($now->lessThanOrEqualTo($loan->approved_at)) {
            return 0;
        }

        $hoursElapsed = $loan->approved_at->diffInHours($now);
        $periodsDue = (int) floor($hoursElapsed / 24);

        if ($periodsDue <= 0) {
            return 0;
        }

        $newPenaltiesCount = 0;
        $borrower = $loan->user ?? User::find($loan->user_id);
        $member = $borrower?->member ?? ($borrower?->phone ? Member::where('phone', $borrower->phone)->first() : null);
        $issuerId = $loan->approved_by ?? $loan->leader_approved_by ?? $loan->user_id;

        for ($cycle = 1; $cycle <= $periodsDue; $cycle++) {
            // Check if this cycle penalty was already issued
            $exists = Penalty::where('loan_id', $loan->id)
                ->where('penalty_cycle', $cycle)
                ->exists();

            if (!$exists) {
                $cycleTime = $loan->approved_at->copy()->addHours($cycle * 24);
                
                Penalty::create([
                    'loan_id' => $loan->id,
                    'user_id' => $loan->user_id,
                    'member_id' => $member?->id,
                    'amount' => self::PENALTY_AMOUNT,
                    'reason' => "Overdue Loan #{$loan->id} Penalty - Day {$cycle} (24h after all leaders confirmation on {$loan->approved_at->format('M d, Y')})",
                    'status' => 'pending',
                    'penalty_cycle' => $cycle,
                    'issued_by' => $issuerId,
                    'created_at' => $cycleTime->isPast() ? $cycleTime : now(),
                    'updated_at' => now(),
                ]);

                $newPenaltiesCount++;
            }
        }

        return $newPenaltiesCount;
    }

    /**
     * Scan all confirmed loans and issue any outstanding 24-hour penalties.
     *
     * @return array Summary of processed loans and created penalties
     */
    public static function applyPenaltiesForAllLoans(): array
    {
        $loans = Loan::whereNotNull('approved_at')
            ->whereIn('status', ['approved'])
            ->get();

        $totalNewPenalties = 0;
        $loansProcessed = 0;

        foreach ($loans as $loan) {
            if (!$loan->isFullyRepaid()) {
                $count = self::applyPenaltiesForLoan($loan);
                if ($count > 0) {
                    $totalNewPenalties += $count;
                }
                $loansProcessed++;
            }
        }

        return [
            'loans_checked' => $loans->count(),
            'loans_processed' => $loansProcessed,
            'penalties_issued' => $totalNewPenalties,
            'total_amount' => $totalNewPenalties * self::PENALTY_AMOUNT,
        ];
    }
}
