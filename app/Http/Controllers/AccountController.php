<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    /**
     * Display a listing of the accounts (tree) and show create form.
     */
   public function index()
{
    $roots = Account::with('children')
        ->whereNull('parent_id')
        ->orderBy('code')
        ->get();

    // لو عندك scopeActive() استخدمه؛ وإلا استخدم where('active', true)
    $parents = Account::where('active', true)
        ->orderBy('code')
        ->get();

    return view('accounts.index', compact('roots', 'parents'));
}



    /**
     * Show the form for creating a new account.
     */
    public function create()
    {
        $parents = Account::active()->orderBy('code')->get();
        return view('accounts.create', compact('parents'));
    }

    /**
     * Store a newly created account in storage.
     */
    public function store(Request $request)
    {
        $types = [
            'Current Asset',
            'Fixed Asset',
            'Current Liability',
            'Non-current Liability',
            'Equity',
            'Revenue',
            'Cost of Revenue',
            'Expense',
        ];

        $validated = $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'type'      => ['required', Rule::in($types)],
            'code'      => ['required', 'string', 'max:50', 'unique:accounts,code'],
            'parent_id' => ['nullable', 'integer', 'exists:accounts,id'],
            'active'    => ['nullable', 'boolean'],
        ]);

        // Ensure boolean value even if the checkbox is unchecked
        $validated['active'] = $request->boolean('active');

        Account::create($validated);

        return redirect()->route('accounts.index')->with('success', 'Account created successfully.');
    }

    /**
     * Show the form for editing the specified account.
     */
    public function edit(Account $account)
    {
        $parents = Account::active()
            ->where('id', '!=', $account->id) // cannot be its own parent
            ->orderBy('code')->get();

        return view('accounts.edit', compact('account', 'parents'));
    }

    /**
     * Update the specified account in storage.
     */
    public function update(Request $request, Account $account)
    {
        $types = [
            'Current Asset',
            'Fixed Asset',
            'Current Liability',
            'Non-current Liability',
            'Equity',
            'Revenue',
            'Cost of Revenue',
            'Expense',
        ];

        $validated = $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'type'      => ['required', Rule::in($types)],
            'code'      => ['required', 'string', 'max:50', Rule::unique('accounts', 'code')->ignore($account->id)],
            'parent_id' => ['nullable', 'integer', 'exists:accounts,id', 'different:id'],
            'active'    => ['nullable', 'boolean'],
        ]);

        $validated['active'] = $request->boolean('active');

        $account->update($validated);

        return redirect()->route('accounts.index')->with('success', 'Account updated successfully.');
    }

    /**
     * Remove the specified account from storage.
     */
    public function destroy(Account $account)
    {
        // Optional: prevent deleting if has children or journal entries
        if ($account->children()->exists()) {
            return back()->withErrors('Cannot delete an account that has child accounts.');
        }
        if (method_exists($account, 'journalEntries') && $account->journalEntries()->exists()) {
            return back()->withErrors('Cannot delete an account with journal entries.');
        }

        $account->delete();

        return redirect()->route('accounts.index')->with('success', 'Account deleted successfully.');
    }

    /**
     * Optional helper to return active accounts (e.g., for async selects)
     */
    public function activeList()
    {
        $accounts = Account::active()->orderBy('code')->get(['id','name','code']);
        return response()->json($accounts);
    }
}
