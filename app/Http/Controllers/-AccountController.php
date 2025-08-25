<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    /**
     * Display the Chart of Accounts with account creation form.
     */
    public function index()
    {
        // Fetch all accounts to display in dropdown and root accounts for chart
        $allAccounts = Account::with('children')->get();
        $accounts = Account::whereNull('parent_id')->with('children')->get();

        return view('accounts.index', compact('accounts', 'allAccounts'));
    }

    /**
     * Store a newly created account in the database.
     */
    public function store(Request $request)
    {
        // Validate input data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:Current Asset,Fixed Asset,Current Liability,Non-current Liability,Equity,Revenue,Cost of Revenue,Expense',
            'code' => 'required|unique:accounts,code',
            'parent_id' => 'nullable|exists:accounts,id',
        ]);

        // Create the account
        Account::create($validated);

        return redirect()->route('accounts.index')->with('success', 'Account created successfully!');
    }

    /**
     * Show the form for editing an existing account.
     */
    public function edit($id)
    {
        $account = Account::findOrFail($id);
        $accounts = Account::where('id', '!=', $id)->get(); // Fetch all accounts except the current one

        return view('accounts.edit', compact('account', 'accounts'));
    }

    /**
     * Update the specified account in the database.
     */
    public function update(Request $request, $id)
    {
        // dd($request->all());
        $account = Account::findOrFail($id);

        // Validate input data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:Current Asset,Fixed Asset,Current Liability,Non-current Liability,Equity,Revenue,Cost of Revenue,Expense',
            'code' => 'required|unique:accounts,code,'. $account->id,
            'parent_id' => 'nullable|exists:accounts,id',
        ],[
            'type.in' => 'The selected type is invalid. Please choose a valid account type.',
            'code.unique' => 'The code must be unique. This code is already used by another account.',
        ]);

        // Update the account
        $account->update($validated);

        return redirect()->route('accounts.index')->with('success', 'Account updated successfully!');
    }

    /**
     * Remove the specified account from the database.
     */
    public function destroy($id)
    {
        $account = Account::findOrFail($id);

        // Check if account has children or associated transactions
        if ($account->children()->exists()) {
            return redirect()->route('accounts.index')->with('error', 'Cannot delete an account with child accounts.');
        }

        // Check for associated journal entries
    if ($account->journalEntries()->exists()) {
        return redirect()->route('accounts.index')
            ->with('error', 'Cannot delete an account with associated journal entries.');
    }

        $account->delete();

        return redirect()->route('accounts.index')->with('success', 'Account deleted successfully!');
    }

    public function search(Request $request)
    {
        $query = $request->get('query');
        $accounts = Account::where('name', 'LIKE', "%{$query}%")
                            ->orWhere('code', 'LIKE', "%{$query}%")
                            ->select('id', 'name', 'code')
                            ->take(10) // Limit suggestions
                            ->get();

        return response()->json($accounts);
    }
}