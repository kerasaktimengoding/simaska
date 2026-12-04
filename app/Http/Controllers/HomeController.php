<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\CashAccount;
use App\Models\CompensationDisbursement;
use App\Models\DeathReport;
use App\Models\Document;
use App\Models\Household;
use App\Models\Member;
use App\Models\Payment;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $accountBalance = CashAccount::where('is_active', true)->sum('balance');

        $stats = [
            'households' => Household::where('is_active', true)->count(),
            'members' => Member::where('status', 'aktif')->count(),
            'cash_balance' => $accountBalance > 0 ? $accountBalance : Payment::sum('amount'),
            'disbursements' => CompensationDisbursement::sum('amount'),
        ];

        $announcements = Announcement::query()
            ->where('is_published', true)
            ->latest('published_at')
            ->latest('id')
            ->take(6)
            ->get();

        $documents = Document::query()
            ->where('is_public', true)
            ->latest('id')
            ->take(6)
            ->get();

        $deathFundSummaries = DeathReport::query()
            ->with(['member', 'payments.household'])
            ->latest('death_date')
            ->take(6)
            ->get();

        return view('home', compact('stats', 'announcements', 'documents', 'deathFundSummaries'));
    }

    public function deathDetail(DeathReport $deathReport): View
    {
        $deathReport->load(['member.household', 'payments.household']);

        return view('death-detail', compact('deathReport'));
    }
}
