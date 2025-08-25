@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Journal Entry</h1>
    <form action="{{ route('journals.update', $journal->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Reference No, Date, and Status -->
        <div class="row mb-3">
            <div class="col-md-4">
                <label for="reference_no" class="form-label">Reference No</label>
                <input type="text" id="reference_no" class="form-control" value="{{ $journal->reference_no }}" disabled>
            </div>
            <div class="col-md-4">
                <label for="date" class="form-label">Date</label>
                <input type="date" id="date" name="date" class="form-control" value="{{ \Carbon\Carbon::parse($journal->date)->format('Y-m-d') }}">

            </div>
            <div class="col-md-4">
                <label for="status" class="form-label">Status: <span id="status-label">{{ $journal->status ? 'Posted' : 'Unposted' }}</span></label>
                <!-- Hidden input for unchecked checkbox -->
                <input type="hidden" name="status" value="0">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="status" name="status" value="1" {{ $journal->status ? 'checked' : '' }}>
                </div>
                <small class="text-muted">Toggle to set as "Posted" or "Unposted".</small>
            </div>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Journal Description</label>
            <textarea name="description" id="description" class="form-control" rows="3">{{ $journal->description }}</textarea>
        </div>

        <div class="mb-3">
            <label for="attachments" class="form-label">Attachments</label>
            <input type="file" name="attachments[]" id="attachments" class="form-control" multiple>
            <p>Existing Attachments:</p>
            <ul>
    @foreach($journal->attachments as $attachment)
        <li>
            <p><strong>Path:</strong> {{ $attachment->path }}</p>
            <p><strong>URL:</strong> {{ Storage::url($attachment->path) }}</p>
            @if(Storage::exists($attachment->path))
                <a href="{{ Storage::url($attachment->path) }}" target="_blank">View Attachment</a>
            @else
                <span class="text-danger">File not found</span>
            @endif
        </li>
    @endforeach
</ul>
        </div>

        <h4>Entries</h4>
        <div id="entries-container">
            @foreach($journalEntries as $index => $entry)
                <div class="row mb-3 entry-row">
                    <div class="col-md-3">
                        <select name="entries[{{ $index }}][account_id]" class="form-select account-select" required>
                            <option value="" disabled>Select Account</option>
                            @foreach($accounts as $account)
                                <option value="{{ $account->id }}" data-type="{{ $account->name }}" {{ $account->id == $entry->account_id ? 'selected' : '' }}>
                                    {{ $account->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="entries[{{ $index }}][cost_center_id]" class="form-select">
                        <option value=""  {{ is_null($entry->cost_center_id) ? 'selected' : '' }}>Select Cost Center</option>
                            @foreach($costCenters as $costCenter)
                                <option value="{{ $costCenter->id }}" {{ $costCenter->id == $entry->cost_center_id ? 'selected' : '' }}>
                                    {{ $costCenter->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="entries[{{ $index }}][activity_id]" class="form-select">
                            <option value=""  {{ is_null($entry->activity_id) ? 'selected' : '' }}>Select Activity</option>
                            @foreach($activities as $activity)
                                <option value="{{ $activity->id }}" {{ $activity->id == $entry->activity_id ? 'selected' : '' }}>
                                    {{ $activity->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-1">
                        <input type="number" step="0.01" name="entries[{{ $index }}][debit]" class="form-control debit-input" placeholder="Debit" value="{{ $entry->debit }}">
                    </div>
                    <div class="col-md-1">
                        <input type="number" step="0.01" name="entries[{{ $index }}][credit]" class="form-control credit-input" placeholder="Credit" value="{{ $entry->credit }}">
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="entries[{{ $index }}][description]" class="form-control" placeholder="Entry Description" value="{{ $entry->description }}">
                    </div>
                    <div class="col-md-2 related-entity-container" style="display: {{ $entry->related_entity_type ? 'block' : 'none' }};">
                        <select name="entries[{{ $index }}][related_entity_id]" class="form-select related-entity-select">
                            <option value="" disabled>Select Related Entity</option>
                            @if($entry->related_entity_type === 'customer')
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" {{ $customer->id == $entry->related_entity_id ? 'selected' : '' }}>
                                        {{ $customer->name }}
                                    </option>
                                @endforeach
                            @elseif($entry->related_entity_type === 'supplier')
                                @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}" {{ $supplier->id == $entry->related_entity_id ? 'selected' : '' }}>
                                        {{ $supplier->name }}
                                    </option>
                                @endforeach
                            @elseif($entry->related_entity_type === 'employee')
                                @foreach($employees as $employee)
                                    <option value="{{ $employee->id }}" {{ $employee->id == $entry->related_entity_id ? 'selected' : '' }}>
                                        {{ $employee->name }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-danger remove-entry">&times;</button>
                    </div>
                </div>
            @endforeach
        </div>
        <button type="button" id="add-entry" class="btn btn-secondary mb-3">Add Entry</button>

        <!-- Totals Row -->
        <div class="row mb-3">
            <div class="col-md-8"></div>
            <div class="col-md-1 text-center">
                <strong>Total Debit:</strong>
                <span id="total-debit">0.00</span>
            </div>
            <div class="col-md-1 text-center">
                <strong>Total Credit:</strong>
                <span id="total-credit">0.00</span>
            </div>
            <div class="col-md-2"></div>
        </div>

        <div class="mb-3">
            <button type="submit" class="btn btn-primary">Update Journal</button>
            <a href="{{ route('journals.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<script>
    // Toggle Status Label
    document.getElementById('status').addEventListener('change', function () {
        const label = document.getElementById('status-label');
        label.textContent = this.checked ? 'Posted' : 'Unposted';
    });

    // Calculate Totals for Debit and Credit
    function calculateTotals() {
        let totalDebit = 0;
        let totalCredit = 0;

        document.querySelectorAll('.debit-input').forEach(input => {
            totalDebit += parseFloat(input.value) || 0;
        });

        document.querySelectorAll('.credit-input').forEach(input => {
            totalCredit += parseFloat(input.value) || 0;
        });

        document.getElementById('total-debit').textContent = totalDebit.toFixed(2);
        document.getElementById('total-credit').textContent = totalCredit.toFixed(2);

        return { totalDebit, totalCredit };
    }

    // Update Totals on Input Change
    document.addEventListener('input', function (event) {
        if (event.target.classList.contains('debit-input') || event.target.classList.contains('credit-input')) {
            calculateTotals();
        }
    });

    // Validate Totals on Form Submit
    document.querySelector('form').addEventListener('submit', function (event) {
        const { totalDebit, totalCredit } = calculateTotals();

        // Check if totals are equal
        if (totalDebit !== totalCredit) {
            event.preventDefault(); // Prevent form submission
            alert('Total Debit and Total Credit must be equal!');
        }
    });

    // Add Entry Row Dynamically
    document.getElementById('add-entry').addEventListener('click', function () {
        const container = document.getElementById('entries-container');
        const index = container.children.length;

        const row = document.createElement('div');
        row.classList.add('row', 'mb-3', 'entry-row');

        row.innerHTML = `
            <div class="col-md-3">
                <select name="entries[${index}][account_id]" class="form-select account-select" required>
                    <option value="" disabled selected>Select Account</option>
                    @foreach($accounts as $account)
                        <option value="{{ $account->id }}" data-type="{{ $account->name }}">{{ $account->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="entries[${index}][cost_center_id]" class="form-select">
                    <option value="" disabled selected>Select Cost Center</option>
                    @foreach($costCenters as $costCenter)
                        <option value="{{ $costCenter->id }}">{{ $costCenter->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="entries[${index}][activity_id]" class="form-select">
                    <option value="" disabled selected>Select Activity</option>
                    @foreach($activities as $activity)
                        <option value="{{ $activity->id }}">{{ $activity->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1">
                <input type="number" step="0.01" name="entries[${index}][debit]" class="form-control debit-input" placeholder="Debit">
            </div>
            <div class="col-md-1">
                <input type="number" step="0.01" name="entries[${index}][credit]" class="form-control credit-input" placeholder="Credit">
            </div>
            <div class="col-md-2">
                <input type="text" name="entries[${index}][description]" class="form-control" placeholder="Entry Description">
            </div>
            <div class="col-md-2 related-entity-container" style="display: none;">
                <select name="entries[${index}][related_entity_id]" class="form-select related-entity-select">
                    <option value="" disabled selected>Select Related Entity</option>
                </select>
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-danger remove-entry">&times;</button>
            </div>
        `;

        container.appendChild(row);
        calculateTotals(); // Update totals when a new row is added
    });

    // Remove Entry Row Dynamically
    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-entry')) {
            e.target.closest('.entry-row').remove();
            calculateTotals(); // Recalculate totals after a row is removed
        }
    });

    // Calculate initial totals
    calculateTotals();
</script>
@endsection
