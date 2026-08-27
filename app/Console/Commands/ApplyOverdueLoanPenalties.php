<?php

namespace App\Console\Commands;

use App\Services\LoanPenaltyService;
use Illuminate\Console\Command;

class ApplyOverdueLoanPenalties extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'loans:apply-penalties';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Apply 2,000/- penalty every 24 hours starting from the time loan was confirmed by all leaders';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Scanning loans for 24-hour overdue penalties...');

        $result = LoanPenaltyService::applyPenaltiesForAllLoans();

        $this->info("Completed scan of {$result['loans_checked']} confirmed loans.");
        $this->info("Issued {$result['penalties_issued']} new penalties totaling TZS " . number_format($result['total_amount'], 0) . ".");

        return Command::SUCCESS;
    }
}
