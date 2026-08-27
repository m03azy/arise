<?php

namespace Tests\Feature;

use App\Models\Loan;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeaderLoanAccessTest extends TestCase
{
    use RefreshDatabase;

    protected User $leader;
    protected User $topLeader;
    protected User $borrower;

    protected function setUp(): void
    {
        parent::setUp();

        $this->leader = User::factory()->create([
            'role' => 'leader',
            'phone' => '+255711111111',
            'region' => 'Dar es Salaam',
        ]);

        $this->topLeader = User::factory()->create([
            'role' => 'top-leader',
            'phone' => '+255722222222',
        ]);

        $this->borrower = User::factory()->create([
            'role' => 'user',
            'phone' => '+255733333333',
            'region' => 'Dar es Salaam',
        ]);
    }

    public function test_leader_can_view_pending_loan_requested_by_user(): void
    {
        $loan = Loan::create([
            'user_id' => $this->borrower->id,
            'amount' => 50000.00,
            'purpose' => 'Farming supplies',
            'status' => 'pending_leader_review',
        ]);

        $response = $this->actingAs($this->leader)
            ->get(route('loans.pending'));

        $response->assertStatus(200);
        $response->assertSee('50,000');
        $response->assertSee($this->borrower->name);
        $response->assertSee('Farming supplies');
    }

    public function test_leader_can_view_and_approve_pending_loan(): void
    {
        $loan = Loan::create([
            'user_id' => $this->borrower->id,
            'amount' => 80000.00,
            'purpose' => 'Inventory',
            'status' => 'pending_leader_review',
        ]);

        // Leader views loan details
        $response = $this->actingAs($this->leader)
            ->get(route('loans.show', $loan));

        $response->assertStatus(200);

        // Leader approves loan
        $approveResponse = $this->actingAs($this->leader)
            ->patch(route('loans.confirm', $loan), [
                'action' => 'approve',
            ]);

        $approveResponse->assertRedirect();
        $freshLoan = $loan->fresh();
        $this->assertEquals('pending_top_leader_review', $freshLoan->status);
        $this->assertEquals($this->leader->id, $freshLoan->leader_approved_by);
        $this->assertNotNull($freshLoan->leader_approved_at);
    }

    public function test_top_leader_can_perform_final_approval_setting_approved_at(): void
    {
        $loan = Loan::create([
            'user_id' => $this->borrower->id,
            'amount' => 120000.00,
            'purpose' => 'Equipment',
            'status' => 'pending_top_leader_review',
            'leader_approved_by' => $this->leader->id,
            'leader_approved_at' => now()->subHours(2),
        ]);

        $response = $this->actingAs($this->topLeader)
            ->patch(route('loans.confirm', $loan), [
                'action' => 'approve',
            ]);

        $response->assertRedirect();
        $freshLoan = $loan->fresh();
        $this->assertEquals('approved', $freshLoan->status);
        $this->assertEquals($this->topLeader->id, $freshLoan->approved_by);
        $this->assertNotNull($freshLoan->approved_at);
    }
}
