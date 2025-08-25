<?php
namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\JournalEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class FinancialStatementsController extends Controller
{
    // Trial Balance
    public function trialBalance(Request $request)
{
    $startDate = $request->input('start_date');
    $endDate = $request->input('end_date');
    $previousStartDate = $request->input('previous_start_date');
    $previousEndDate = $request->input('previous_end_date');

    $accounts = Account::with(['journalEntries' => function ($query) use ($startDate, $endDate) {
        $query->whereHas('journal', function ($journalQuery) use ($startDate, $endDate) {
            $journalQuery->whereBetween('date', [$startDate, $endDate]);
        });
    }])->get();

    $trialBalance = $accounts->map(function ($account) {
        $debit = $account->journalEntries->sum('debit');
        $credit = $account->journalEntries->sum('credit');
        return [
            'name' => $account->name,
            'type' => $account->type,
            'debit' => $debit,
            'credit' => $credit,
        ];
    });

    return view('reports.trial_balance', compact('trialBalance'));
}


    // Balance Sheet
    public function balanceSheet(Request $request)
    {
        $startDate = $request->input('start_date');
        $comparison = $request->input('comparison', 'none');
        $entryStatus = $request->input('posted', 'all');

        $accounts = Account::with(['journalEntries' => function ($query) use ($startDate, $entryStatus) {
            if ($startDate) {
                $query->whereHas('journal', function ($journalQuery) use ($startDate) {
                    $journalQuery->where('date', '<=', $startDate);
                });
            }
            if ($entryStatus === 'posted') {
                $query->where('status', 1); // 1 for posted
            } elseif ($entryStatus === 'unposted') {
                $query->where('status', 0); // 0 for unposted
            }
        }])->get();

        $currentAssets = $accounts->filter(function ($account) {
            return $account->type === 'Current Asset';
        });

        $fixedAssets = $accounts->filter(function ($account) {
            return $account->type === 'Fixed Asset';
        });

        $liabilities = $accounts->filter(function ($account) {
            return in_array($account->type, ['Current Liability', 'Non-current Liability']);
        });

        $equity = $accounts->filter(function ($account) {
            return $account->type === 'Equity';
        });

        $comparisonData = null;
        if ($comparison === 'previous' && $startDate) {
            $previousDate = date('Y-m-d', strtotime('-1 year', strtotime($startDate)));
            $comparisonData = Account::with(['journalEntries' => function ($query) use ($previousDate, $entryStatus) {
                $query->whereHas('journal', function ($journalQuery) use ($previousDate) {
                    $journalQuery->where('date', '<=', $previousDate);
                });
                if ($entryStatus === 'posted') {
                    $query->where('status', 1); // 1 for posted
                } elseif ($entryStatus === 'unposted') {
                    $query->where('status', 0); // 0 for unposted
                }
            }])->get();
        }

        return view('reports.balance_sheet', compact('currentAssets', 'fixedAssets', 'liabilities', 'equity', 'comparisonData'));
    }


    // Income Statement
    public function incomeStatement(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
    
        // Fetch accounts with filtered journal entries
        $accounts = Account::with(['journalEntries' => function ($query) use ($startDate, $endDate) {
            $query->whereHas('journal', function ($journalQuery) use ($startDate, $endDate) {
                $journalQuery->whereBetween('date', [$startDate, $endDate]);
            });
        }])->get();
    
        // Filter revenue and expenses accounts
        $revenue = $accounts->filter(function ($account) {
            return $account->type === 'Revenue';
        });
    
        $expenses = $accounts->filter(function ($account) {
            return $account->type === 'Expense';
        });
    
        return view('reports.income_statement', compact('revenue', 'expenses'));
    }
    
    // Cash Flow Statement
    public function cashFlow(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $cashAccounts = Account::where('name', 'LIKE', '%cash%')
            ->with(['journalEntries.journal' => function ($query) use ($startDate, $endDate) {
                $query->whereHas('journal', function ($journalQuery) use ($startDate, $endDate) {
                    $journalQuery->whereBetween('date', [$startDate, $endDate]);
                });
            }])->get();

        $cashFlows = $cashAccounts->map(function ($account) {
            $debit = $account->journalEntries->whereNotNull('journal.date')->sum('debit');
            $credit = $account->journalEntries->whereNotNull('journal.date')->sum('credit');
            return [
                'name' => $account->name,
                'cash_inflow' => $debit,
                'cash_outflow' => $credit,
            ];
        });

        return view('reports.cash_flow', compact('cashFlows'));
    }
}
