@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Create Journal Entry</h1>
    <form action="{{ route('journals.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Reference No, Date, and Status -->
        <div class="row mb-3">
            <div class="col-md-4">
                <label for="reference_no" class="form-label">Reference No</label>
                <input type="text" id="reference_no" class="form-control" value="(Auto-generated)" disabled>
            </div>
            <div class="col-md-4">
                <label for="date" class="form-label">Date</label>
                <input type="date" id="date" class="form-control" value="{{ now()->format('Y-m-d') }}" disabled>
            </div>
            <div class="col-md-4">
                <label for="status" class="form-label">Status: <span id="status-label">Unposted</span></label>
                <input type="hidden" name="status" value="0">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="status" name="status" value="1">
                </div>
            </div>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Journal Description</label>
            <textarea name="description" id="description" class="form-control" rows="3"></textarea>
        </div>

        <div class="mb-3">
            <label for="attachments" class="form-label">Attachments</label>
            <input type="file" name="attachments[]" id="attachments" class="form-control" multiple>
        </div>

        <h4>Entries</h4>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Account</th>
                    <th>Description</th>
                    <th>Debit</th>
                    <th>Credit</th>
                    <th>Cost Center</th>
                    <th>Activity</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="entries-container">
                <tr class="entry-row">
                    <td>
                        <select name="entries[0][account_id]" class="select2 form-select account-select" required>
                            <option value="" disabled selected>Select Account</option>
                            @foreach($accounts as $account)
                                <option value="{{ $account->id }}">{{ $account->code }} {{ $account->name }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td><input type="text" name="entries[0][description]" class="form-control" placeholder=""></td>
                    <td><input type="number" step="0.01" name="entries[0][debit]" class="form-control debit-input" placeholder=""></td>
                    <td><input type="number" step="0.01" name="entries[0][credit]" class="form-control credit-input" placeholder=""></td>
                    <td>
                        <select name="entries[0][cost_center_id]" class="select2 form-select cost-center-select">
                            <option value="" disabled selected>Select Cost Center</option>
                            @foreach($costCenters as $costCenter)
                                <option value="{{ $costCenter->id }}">{{ $costCenter->name }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <select name="entries[0][activity_id]" class="select2 form-select activity-select">
                            <option value="" disabled selected>Select Activity</option>
                            @foreach($activities as $activity)
                                <option value="{{ $activity->id }}">{{ $activity->name }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td><button type="button" class="btn btn-danger remove-entry">&times;</button></td>
                </tr>
            </tbody>
        </table>
        <button type="button" id="add-entry" class="btn btn-secondary mb-3">Add Entry</button>

        <!-- Totals Row -->
        <div class="row mb-3">
            <div class="col-md-8"></div>
            <div class="col-md-2 text-center">
                <strong>Total Debit: <span id="total-debit">0.00</span></strong>
            </div>
            <div class="col-md-2 text-center">
                <strong>Total Credit: <span id="total-credit">0.00</span></strong>
            </div>
        </div>

        <div class="mb-3">
            <button type="submit" class="btn btn-primary">Save Journal</button>
            <a href="{{ route('journals.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<!-- Include Select2 CSS and JS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/js/select2.min.js"></script>

<script>
    $(document).ready(function () {
        // Initialize Select2 for existing dropdowns
        $('.select2').select2();

        // Add new entry row dynamically
        $('#add-entry').on('click', function () {
            const container = $('#entries-container');
            const index = container.children().length;

            const row = `
                <tr class="entry-row">
                    <td>
                        <select name="entries[${index}][account_id]" class="select2 form-select account-select" required>
                            <option value="" disabled selected>Select Account</option>
                            @foreach($accounts as $account)
                                <option value="{{ $account->id }}">{{ $account->code }} {{ $account->name }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td><input type="text" name="entries[${index}][description]" class="form-control" placeholder="Description"></td>
                    <td><input type="number" step="0.01" name="entries[${index}][debit]" class="form-control debit-input" placeholder="Debit"></td>
                    <td><input type="number" step="0.01" name="entries[${index}][credit]" class="form-control credit-input" placeholder="Credit"></td>
                    <td>
                        <select name="entries[${index}][cost_center_id]" class="select2 form-select cost-center-select">
                            <option value="" disabled selected>Select Cost Center</option>
                            @foreach($costCenters as $costCenter)
                                <option value="{{ $costCenter->id }}">{{ $costCenter->name }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <select name="entries[${index}][activity_id]" class="select2 form-select activity-select">
                            <option value="" disabled selected>Select Activity</option>
                            @foreach($activities as $activity)
                                <option value="{{ $activity->id }}">{{ $activity->name }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td><button type="button" class="btn btn-danger remove-entry">&times;</button></td>
                </tr>
            `;

            container.append(row);

            // Initialize Select2 for the new dropdowns
            container.find('.select2').select2();
        });

        // Remove entry row
        $(document).on('click', '.remove-entry', function () {
            $(this).closest('.entry-row').remove();
            calculateTotals();
        });

        // Calculate totals
        function calculateTotals() {
            let totalDebit = 0;
            let totalCredit = 0;

            $('.debit-input').each(function () {
                totalDebit += parseFloat($(this).val()) || 0;
            });

            $('.credit-input').each(function () {
                totalCredit += parseFloat($(this).val()) || 0;
            });

            $('#total-debit').text(totalDebit.toFixed(2));
            $('#total-credit').text(totalCredit.toFixed(2));
        }

        // Update totals on input change
        $(document).on('input', '.debit-input, .credit-input', function () {
            calculateTotals();
        });

        // Validate form on submission
        $('form').on('submit', function (e) {
            const totalDebit = parseFloat($('#total-debit').text());
            const totalCredit = parseFloat($('#total-credit').text());
            if (totalDebit !== totalCredit) {
                e.preventDefault();
                alert('Total Debit and Credit must be equal!');
            }
        });

        calculateTotals();
    });
</script>

@endsection

