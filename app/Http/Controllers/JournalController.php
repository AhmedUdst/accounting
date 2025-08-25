<?php

namespace App\Http\Controllers;

use App\Models\Journal;
use App\Models\JournalEntry;
use App\Models\Account;
use App\Models\CostCenter;
use App\Models\Activity;
use App\Models\Customer;
use App\Models\Supplier;
use App\Models\Employee;
use App\Models\Bank;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JournalController extends Controller
{
    public function index()
    {
        $journals = Journal::with('journalEntries')->get();

        return view('journals.index', compact('journals'));
    }

    public function create()
    {
        $accounts = Account::whereNotIn('id', function ($query) {
            $query->select('parent_id')->from('accounts')->whereNotNull('parent_id');
        })->orderBy('code')->get();
        $costCenters = CostCenter::all();
        $activities = Activity::all();
        $customers = Customer::all();
        $suppliers = Supplier::all();
        $employees = Employee::all();
        $banks = Bank::all();
        return view('journals.create', compact('accounts', 'costCenters', 'activities', 'customers', 'suppliers' ,'employees' , 'banks'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $validated = $request->validate([
            'description' => 'nullable|string',
            'status' => 'required|boolean',
            'attachments.*' => 'file|mimes:jpg,png,pdf,docx|max:2048',
            'entries' => 'required|array',
            'entries.*.account_id' => 'required|exists:accounts,id',
            'entries.*.debit' => 'nullable|numeric|min:0',
            'entries.*.credit' => 'nullable|numeric|min:0',
            'entries.*.cost_center_id' => 'nullable|exists:cost_centers,id',
            'entries.*.activity_id' => 'nullable|exists:activities,id',
            'entries.*.related_entity_type' => 'nullable|string|in:bank,customer,supplier,employee',
            'entries.*.related_entity_id' => 'nullable|integer',
            'entries.*.description' => 'nullable|string|max:255',
        ]);

        $reference_no = 'JV/' . now()->year . '/' . now()->month . '/' . (Journal::count() + 1);

        $journal = Journal::create([
            'reference_no' => $reference_no,
            'date' => now(),
            'description' => $validated['description'],
            'status' => $request->status,
        ]);

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('attachments');
                $journal->attachments()->create(['path' => $path]);
            }
        }

        foreach ($validated['entries'] as $entry) {
            $entry['debit'] = $entry['debit'] ?? 0;
            $entry['credit'] = $entry['credit'] ?? 0;

            if ($entry['debit'] == 0 && $entry['credit'] == 0) {
                continue;
            }

            $journal->journalEntries()->create([
                'account_id' => $entry['account_id'],
                'debit' => $entry['debit'],
                'credit' => $entry['credit'],
                'cost_center_id' => $entry['cost_center_id'] ?? null,
                'activity_id' => $entry['activity_id'] ?? null,
                'related_entity_type' => $entry['related_entity_type'] ?? null,
                'related_entity_id' => $entry['related_entity_id'] ?? null,
                'description' => $entry['description'] ?? null,
            ]);
        }

        return redirect()->route('journals.index')->with('success', 'Journal entry created successfully!');
    }

    public function edit(Journal $journal)
    {
        // dd(Storage::url('attachments/07B4cqZinbBVNGI4hSGAPm8eRNnLMbEqULw5gnoy.pdf'));
        $accounts = Account::whereNotIn('id', function ($query) {
            $query->select('parent_id')->from('accounts')->whereNotNull('parent_id');
        })->get();
        $costCenters = CostCenter::all();
        $activities = Activity::all();
        $customers = Customer::all();

        $journalEntries = $journal->journalEntries()->get();

        return view('journals.edit', compact('journal', 'accounts', 'costCenters', 'activities', 'customers', 'journalEntries'));
        

    }

    public function update(Request $request, Journal $journal)
    {
        // dd($request->all());
        $validated = $request->validate([
            'description' => 'nullable|string',
            'status' => 'required|boolean',
            'attachments.*' => 'file|mimes:jpg,png,pdf,docx|max:2048',
            'entries' => 'required|array',
            'entries.*.account_id' => 'required|exists:accounts,id',
            'entries.*.debit' => 'nullable|numeric|min:0',
            'entries.*.credit' => 'nullable|numeric|min:0',
            'entries.*.cost_center_id' => 'nullable|exists:cost_centers,id',
            'entries.*.activity_id' => 'nullable|exists:activities,id',
            'entries.*.related_entity_type' => 'nullable|string|in:bank,customer,supplier,employee',
            'entries.*.related_entity_id' => 'nullable|integer',
            'entries.*.description' => 'nullable|string|max:255',
        ]);

        $journal->update([
            'description' => $validated['description'],
            'status' => $request->status,
        ]);

        $journal->journalEntries()->delete();

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('attachments');
                $journal->attachments()->create(['path' => $path]);
            }
        }

        foreach ($validated['entries'] as $entry) {
            $entry['debit'] = $entry['debit'] ?? 0;
            $entry['credit'] = $entry['credit'] ?? 0;

            if ($entry['debit'] == 0 && $entry['credit'] == 0) {
                continue;
            }

            $journal->journalEntries()->create([
                'account_id' => $entry['account_id'],
                'debit' => $entry['debit'],
                'credit' => $entry['credit'],
                'cost_center_id' => $entry['cost_center_id'] ?? null,
                'activity_id' => $entry['activity_id'] ?? null,
                'related_entity_type' => $entry['related_entity_type'] ?? null,
                'related_entity_id' => $entry['related_entity_id'] ?? null,
                'description' => $entry['description'] ?? null,
            ]);
        }

        return redirect()->route('journals.index')->with('success', 'Journal entry updated successfully!');
    }

    public function destroy(Journal $journal)
    {
        $journal->journalEntries()->delete();
        $journal->delete();

        return redirect()->route('journals.index')->with('success', 'Journal entry deleted successfully!');
    }
}
