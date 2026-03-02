<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Account;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class ReportController extends Controller
{
    public function index()
    {
        $years = Transaction::selectRaw('YEAR(created_at) as year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year')
            ->toArray();

        if (empty($years)) {
            $years = [date('Y')];
        }

        return view('reports.index', compact('years'));
    }

    public function generate(Request $request)
    {
        $year = $request->year;
        $month = $request->month;

        $accounts = Account::with(['customer', 'transactions' => function ($q) use ($year, $month) {
            $q->whereYear('created_at', $year)->whereMonth('created_at', $month);
        }])->whereHas('transactions', function ($q) use ($year, $month) {
            $q->whereYear('created_at', $year)->whereMonth('created_at', $month);
        })->get();

        $reportData = [];
        $totalDisbursement = 0;
        $totalPayments = 0;

        foreach ($accounts as $account) {
            $disbursement = $account->transactions->where('type', 'disbursement')->sum('amount');
            $payments = $account->transactions->where('type', 'payment')->sum('amount');

            $reportData[] = [
                'client_name' => $account->customer ? $account->customer->name : 'N/A',
                'account_no' => $account->account_number,
                'disbursement' => $disbursement,
                'payments' => $payments,
            ];

            $totalDisbursement += $disbursement;
            $totalPayments += $payments;
        }

        return view('reports.result', compact(
            'reportData', 'totalDisbursement', 'totalPayments', 'year', 'month'
        ));
    }

    public function downloadPdf(Request $request)
    {
        $year = $request->year;
        $month = $request->month;

        $accounts = Account::with(['customer', 'transactions' => function ($q) use ($year, $month) {
            $q->whereYear('created_at', $year)->whereMonth('created_at', $month);
        }])->whereHas('transactions', function ($q) use ($year, $month) {
            $q->whereYear('created_at', $year)->whereMonth('created_at', $month);
        })->get();

        $reportData = [];
        $totalDisbursement = 0;
        $totalPayments = 0;

        foreach ($accounts as $account) {
            $disbursement = $account->transactions->where('type', 'disbursement')->sum('amount');
            $payments = $account->transactions->where('type', 'payment')->sum('amount');

            $reportData[] = [
                'client_name' => $account->customer ? $account->customer->name : 'N/A',
                'account_no' => $account->account_number,
                'disbursement' => $disbursement,
                'payments' => $payments,
            ];

            $totalDisbursement += $disbursement;
            $totalPayments += $payments;
        }

        $pdf = PDF::loadView('reports.pdf', compact(
            'reportData', 'totalDisbursement', 'totalPayments', 'year', 'month'
        ));

        return $pdf->download("Monthly_Report_{$year}_{$month}.pdf");
    }
}
