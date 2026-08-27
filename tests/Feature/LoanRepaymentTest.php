<?php

namespace Tests\Feature;

use App\Models\Loan;
use App\Models\LoanRepayment;
use App\Models\Member;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoanRepaymentTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected User $admin;
    protected User $leader;
    protected Loan $disbursedLoan;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create([
            'role' => 'user',
            'phone' => '+255712345678',
        ]);

        $this->admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->leader = User::factory()->create([
            'role' => 'leader',
        ]);

        // Create an approved and disbursed loan for the user
        $this->disbursedLoan = Loan::create([
            'user_id' => $this->user->id,
            'amount' => 100000.00,
            'purpose' => 'Business expansion',
            'status' => 'approved',
            'payment_amount' => 100000.00,
            'payment_date' => now()->subDays(10),
            'payment_method' => 'bank_transfer',
            'disbursed_by' => $this->admin->id,
            'disbursed_at' => now()->subDays(10),
        ]);
    }

    public function test_user_can_view_repayment_form_for_disbursed_loan(): void
    {
        $response = $this->actingAs($this->user)
            ->get(route('loans.repay', $this->disbursedLoan));

        $response->assertStatus(200);
        $response->assertSee('Loan Repayment');
        $response->assertSee('100,000');
        $response->assertSee('M-Pesa');
    }

    public function test_user_cannot_view_repayment_form_for_pending_or_undisbursed_loan(): void
    {
        $pendingLoan = Loan::create([
            'user_id' => $this->user->id,
            'amount' => 50000.00,
            'purpose' => 'Tools',
            'status' => 'pending_leader_review',
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('loans.repay', $pendingLoan));

        $response->assertRedirect(route('loans.show', $pendingLoan));
        $response->assertSessionHas('error');
    }

    public function test_user_cannot_access_repayment_form_for_another_users_loan(): void
    {
        $otherUser = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($otherUser)
            ->get(route('loans.repay', $this->disbursedLoan));

        $response->assertStatus(403);
    }

    public function test_user_can_submit_valid_partial_repayment(): void
    {
        $response = $this->actingAs($this->user)
            ->post(route('loans.repay.store', $this->disbursedLoan), [
                'amount' => 35000.00,
                'payment_date' => now()->format('Y-m-d'),
                'payment_method' => 'mpesa',
                'reference_number' => 'MPESA123456',
                'notes' => 'First installment',
            ]);

        $response->assertRedirect(route('loans.show', $this->disbursedLoan));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('loan_repayments', [
            'loan_id' => $this->disbursedLoan->id,
            'user_id' => $this->user->id,
            'amount' => 35000.00,
            'payment_method' => 'mpesa',
            'reference_number' => 'MPESA123456',
            'status' => 'completed',
        ]);

        $freshLoan = $this->disbursedLoan->fresh();
        $this->assertEquals(35000.00, $freshLoan->total_paid);
        $this->assertEquals(65000.00, $freshLoan->remaining_balance);
        $this->assertEquals(35.0, $freshLoan->repayment_progress_percentage);
        $this->assertFalse($freshLoan->isFullyRepaid());
        $this->assertTrue($freshLoan->isPartiallyRepaid());
    }

    public function test_repayment_cannot_exceed_remaining_balance(): void
    {
        // Add an initial payment of 80,000
        LoanRepayment::create([
            'loan_id' => $this->disbursedLoan->id,
            'user_id' => $this->user->id,
            'amount' => 80000.00,
            'payment_date' => now()->subDay(),
            'payment_method' => 'cash',
            'status' => 'completed',
            'recorded_by' => $this->user->id,
        ]);

        // Attempt to repay 30,000 when remaining balance is only 20,000
        $response = $this->actingAs($this->user)
            ->post(route('loans.repay.store', $this->disbursedLoan), [
                'amount' => 30000.00,
                'payment_date' => now()->format('Y-m-d'),
                'payment_method' => 'mpesa',
            ]);

        $response->assertSessionHasErrors('amount');
        $this->assertEquals(1, $this->disbursedLoan->repayments()->count());
    }

    public function test_full_repayment_marks_loan_as_fully_repaid(): void
    {
        $response = $this->actingAs($this->user)
            ->post(route('loans.repay.store', $this->disbursedLoan), [
                'amount' => 100000.00,
                'payment_date' => now()->format('Y-m-d'),
                'payment_method' => 'bank_transfer',
                'reference_number' => 'BANK998877',
            ]);

        $response->assertRedirect(route('loans.show', $this->disbursedLoan));
        $freshLoan = $this->disbursedLoan->fresh();

        $this->assertEquals(100000.00, $freshLoan->total_paid);
        $this->assertEquals(0.00, $freshLoan->remaining_balance);
        $this->assertEquals(100.0, $freshLoan->repayment_progress_percentage);
        $this->assertTrue($freshLoan->isFullyRepaid());
        $this->assertEquals('Fully Repaid', $freshLoan->getStatusText());
    }

    public function test_transaction_ledger_is_created_when_member_exists(): void
    {
        $member = Member::create([
            'name' => $this->user->name,
            'phone' => $this->user->phone,
            'church' => 'Central Parish',
            'location' => 'Dar es Salaam',
            'role' => 'member',
            'status' => 'active',
            'join_date' => now(),
            'current_balance' => 500000.00,
        ]);

        $this->actingAs($this->user)
            ->post(route('loans.repay.store', $this->disbursedLoan), [
                'amount' => 50000.00,
                'payment_date' => now()->format('Y-m-d'),
                'payment_method' => 'mpesa',
                'reference_number' => 'MPESA_REF_100',
            ]);

        $this->assertDatabaseHas('transactions', [
            'member_id' => $member->id,
            'transaction_type' => 'loan_payment',
            'amount' => 50000.00,
            'mpesa_receipt' => 'MPESA_REF_100',
        ]);
    }

    public function test_loan_repayments_index_displays_user_repayments(): void
    {
        LoanRepayment::create([
            'loan_id' => $this->disbursedLoan->id,
            'user_id' => $this->user->id,
            'amount' => 25000.00,
            'payment_date' => now(),
            'payment_method' => 'mpesa',
            'reference_number' => 'REF25000',
            'status' => 'completed',
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('loan-repayments.index'));

        $response->assertStatus(200);
        $response->assertSee('REF25000');
        $response->assertSee('25,000');
    }

    public function test_admin_can_delete_repayment(): void
    {
        $repayment = LoanRepayment::create([
            'loan_id' => $this->disbursedLoan->id,
            'user_id' => $this->user->id,
            'amount' => 15000.00,
            'payment_date' => now(),
            'payment_method' => 'cash',
            'status' => 'completed',
        ]);

        $response = $this->actingAs($this->admin)
            ->delete(route('loan-repayments.destroy', $repayment));

        $response->assertRedirect(route('loans.show', $this->disbursedLoan));
        $this->assertDatabaseMissing('loan_repayments', [
            'id' => $repayment->id,
        ]);
    }
}
