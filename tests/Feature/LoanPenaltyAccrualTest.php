<?php

namespace Tests\Feature;

use App\Models\Loan;
use App\Models\LoanRepayment;
use App\Models\Penalty;
use App\Models\User;
use App\Services\LoanPenaltyService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoanPenaltyAccrualTest extends TestCase
{
    use RefreshDatabase;

    protected User $borrower;
    protected User $leader;
    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->borrower = User::factory()->create([
            'role' => 'user',
            'phone' => '+255744444444',
        ]);

        $this->leader = User::factory()->create(['role' => 'leader']);
        $this->admin = User::factory()->create(['role' => 'admin']);
    }

    public function test_no_penalty_accrues_before_24_hours(): void
    {
        $loan = Loan::create([
            'user_id' => $this->borrower->id,
            'amount' => 100000.00,
            'purpose' => 'Business',
            'status' => 'approved',
            'approved_by' => $this->admin->id,
            'approved_at' => now()->subHours(12), // Only 12 hours ago
            'payment_amount' => 100000.00,
            'disbursed_at' => now()->subHours(12),
        ]);

        $penaltiesCreated = LoanPenaltyService::applyPenaltiesForLoan($loan);

        $this->assertEquals(0, $penaltiesCreated);
        $this->assertEquals(0, $loan->penalties()->count());
        $this->assertEquals(0.00, $loan->total_penalties);
    }

    public function test_single_penalty_accrues_after_24_hours(): void
    {
        $loan = Loan::create([
            'user_id' => $this->borrower->id,
            'amount' => 100000.00,
            'purpose' => 'Business',
            'status' => 'approved',
            'approved_by' => $this->admin->id,
            'approved_at' => now()->subHours(26), // 26 hours ago (> 24h)
            'payment_amount' => 100000.00,
            'disbursed_at' => now()->subHours(26),
        ]);

        $penaltiesCreated = LoanPenaltyService::applyPenaltiesForLoan($loan);

        $this->assertEquals(1, $penaltiesCreated);
        $this->assertDatabaseHas('penalties', [
            'loan_id' => $loan->id,
            'user_id' => $this->borrower->id,
            'amount' => 2000.00,
            'penalty_cycle' => 1,
            'status' => 'pending',
        ]);

        $freshLoan = $loan->fresh();
        $this->assertEquals(2000.00, $freshLoan->total_penalties);
    }

    public function test_multiple_penalties_accrue_for_each_24_hour_period(): void
    {
        $loan = Loan::create([
            'user_id' => $this->borrower->id,
            'amount' => 100000.00,
            'purpose' => 'Business',
            'status' => 'approved',
            'approved_by' => $this->admin->id,
            'approved_at' => now()->subHours(74), // 74 hours ago = 3 full 24h cycles
            'payment_amount' => 100000.00,
            'disbursed_at' => now()->subHours(74),
        ]);

        $penaltiesCreated = LoanPenaltyService::applyPenaltiesForLoan($loan);

        $this->assertEquals(3, $penaltiesCreated);
        $this->assertEquals(3, $loan->penalties()->count());
        $this->assertEquals(6000.00, $loan->fresh()->total_penalties);

        // Re-running does not duplicate existing cycles
        $secondRun = LoanPenaltyService::applyPenaltiesForLoan($loan);
        $this->assertEquals(0, $secondRun);
        $this->assertEquals(3, $loan->penalties()->count());
    }

    public function test_penalties_do_not_accrue_after_loan_is_fully_repaid(): void
    {
        $loan = Loan::create([
            'user_id' => $this->borrower->id,
            'amount' => 50000.00,
            'purpose' => 'Business',
            'status' => 'approved',
            'approved_by' => $this->admin->id,
            'approved_at' => now()->subDays(5),
            'payment_amount' => 50000.00,
            'disbursed_at' => now()->subDays(5),
        ]);

        // Fully repay the loan
        LoanRepayment::create([
            'loan_id' => $loan->id,
            'user_id' => $this->borrower->id,
            'amount' => 50000.00,
            'payment_date' => now()->subDays(5),
            'payment_method' => 'mpesa',
            'status' => 'completed',
        ]);

        $penaltiesCreated = LoanPenaltyService::applyPenaltiesForLoan($loan);
        $this->assertEquals(0, $penaltiesCreated);
        $this->assertEquals(0, $loan->penalties()->count());
    }

    public function test_artisan_command_applies_penalties_for_all_overdue_loans(): void
    {
        Loan::create([
            'user_id' => $this->borrower->id,
            'amount' => 80000.00,
            'purpose' => 'Retail',
            'status' => 'approved',
            'approved_by' => $this->admin->id,
            'approved_at' => now()->subHours(50), // 2 cycles
            'payment_amount' => 80000.00,
            'disbursed_at' => now()->subHours(50),
        ]);

        $this->artisan('loans:apply-penalties')
            ->assertSuccessful();

        $this->assertEquals(2, Penalty::count());
        $this->assertEquals(4000.00, Penalty::sum('amount'));
    }
}
