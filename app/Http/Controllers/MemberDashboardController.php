<?php

namespace App\Http\Controllers;

use App\Models\Contribution;
use App\Models\Loan;
use Illuminate\Http\Request;
use PDF;

class MemberDashboardController extends Controller
{
    /**
     * Show member dashboard
     */
    public function index()
    {
        $user = auth()->user();
        
        // Get user's loans (loans are linked to users via user_id)
        $loans = Loan::where('user_id', $user->id)
            ->with(['leaderApprover', 'approver', 'disburser'])
            ->latest()
            ->take(5)
            ->get();
        
        $activeLoans = Loan::where('user_id', $user->id)
            ->whereIn('status', ['approved', 'pending_leader_review', 'pending_top_leader_review'])
            ->count();
        
        $totalLoanAmount = Loan::where('user_id', $user->id)
            ->whereNotNull('disbursed_at')
            ->sum('payment_amount');
        
        // For contributions, we show empty data since contributions are tied to members table
        // which is separate from users. This can be enhanced later.
        $contributions = collect([]);
        $totalContributions = 0;
        $thisMonthContributions = 0;
        $monthlyData = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthlyData[] = [
                'month' => $month->format('M'),
                'total' => 0
            ];
        }
        
        return view('member.dashboard', compact(
            'contributions',
            'totalContributions',
            'thisMonthContributions',
            'loans',
            'activeLoans',
            'totalLoanAmount',
            'monthlyData'
        ));
    }
    
    /**
     * Show contribution history
     */
    public function contributions()
    {
        $contributions = collect([]);
        
        return view('member.contributions', compact('contributions'));
    }
    
    /**
     * Download personal statement PDF
     */
    public function downloadStatement()
    {
        $user = auth()->user();
        $contributions = collect([]);
        $totalContributions = 0;
        
        $data = [
            'user' => $user,
            'contributions' => $contributions,
            'totalContributions' => $totalContributions,
            'generatedDate' => now()->format('d M Y')
        ];
        
        $pdf = PDF::loadView('pdfs.member-statement', $data);
        return $pdf->download('my-statement-' . now()->format('Y-m-d') . '.pdf');
    }
}
