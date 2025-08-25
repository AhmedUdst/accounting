<?php

// DashboardController.php
namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Journal;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAccounts = Account::count();
        $totalJournal = Journal::count();

        // $totalDebits = Transaction::where('type', 'Debit')->sum('amount');
        // $totalCredits = Transaction::where('type', 'Credit')->sum('amount');

        // $netBalance = $totalDebits - $totalCredits;

        return view('dashboard.index', compact('totalAccounts', 'totalJournal', 'totalJournal', 'totalJournal', 'totalJournal'));
    }
}