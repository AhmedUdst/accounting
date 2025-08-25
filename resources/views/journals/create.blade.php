@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Create Journal Entry</h1>
    <form action="{{ route('journals.store') }}" method="POST" enctype="multipart/form-data" role="form">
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
            <label for="description" class="form-label" aria-labelledby="descriptionLabel">Journal Description</label>
            <textarea name="description" id="description" class="form-control" rows="3" aria-required="true"></textarea>
        </div>

        <div class="mb-3">
            <label for="attachments" class="form-label">Attachments</label>
            <input type="file" name="attachments[]" id="attachments" class="form-control" multiple>
            <div id="preview-container" style="margin-top: 10px;"></div>
        </div>

        <h4>Entries</h4>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Account</th>
                    <th>Description</th>
                    <th>Debit</th>
                    <th>Credit</th>
                    <th>Account Details</th>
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
                        <select name="entries[0][related_entity_id]" class="select2 form-select customer-select" style="display: none; width: 150px;">
                            <option value="" disabled selected>Select Customer</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                            @endforeach
                        </select>
                        <select name="entries[0][related_entity_id]" class="select2 form-select supplier-select" style="display: none; width: 150px;">
                            <option value="" disabled selected>Select Supplier</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                            @endforeach
                        </select>
                        <select name="entries[0][related_entity_id]" class="select2 form-select employee-select" style="display: none; width: 150px;">
                            <option value="" disabled selected>Select Employee</option>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                            @endforeach
                        </select>
                        <select name="entries[0][related_entity_id]" class="select2 form-select bank-select" style="display: none; width: 150px;">
                            <option value="" disabled selected>Select Bank</option>
                            @foreach($banks as $bank)
                                <option value="{{ $bank->id }}">{{ $bank->name }}</option>
                            @endforeach
                        </select>
                    </td>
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
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/js/select2.min.js"></script>
<script>
    $(document).ready(function () {
        // Initialize Select2 for all dropdowns
        $('.select2').select2();

        // Ensure all customer dropdowns and their Select2 containers are hidden on load
        $('.customer-select').each(function () {
                $(this).hide(); // Hide the original select element
                $(this).next('.select2-container').hide(); // Hide the Select2 container
        });

        // Ensure all supplier dropdowns and their Select2 containers are hidden on load
        $('.supplier-select').each(function () {
            $(this).hide(); // Hide the original select element
            $(this).next('.select2-container').hide(); // Hide the Select2 container
        });

        $('.employee-select').each(function () {
            $(this).hide(); // Hide the original select element
            $(this).next('.select2-container').hide(); // Hide the Select2 container
        });
        $('.bank-select').each(function () {
            $(this).hide(); // Hide the original select element
            $(this).next('.select2-container').hide(); // Hide the Select2 container
        });

        // $("input").focus(function(){
        //     $(this).css("background-color", "yellow");
        // });
        //Preview image and PDF uploads before submission.
        $('#attachments').on('change', function () {
            const files = this.files;
            const previewContainer = $('#preview-container');
            previewContainer.empty();

            Array.from(files).forEach(file => {
                const reader = new FileReader();
                reader.onload = function (e) {
                    if (file.type.startsWith('image/')) {
                        previewContainer.append(`<img src="${e.target.result}" alt="${file.name}" style="max-width: 100px; margin-right: 10px;">`);
                    } else if (file.type === 'application/pdf') {
                        previewContainer.append(`<embed src="${e.target.result}" type="application/pdf" width="100" height="100" style="margin-right: 10px;">`);
                    }
                };
                reader.readAsDataURL(file);
            });
        });


        $(document).on('change', '.account-select', function () {
            const row = $(this).closest('.entry-row');
            const selectedAccount = $(this).find(':selected').text().trim();
            // Get the selected account name
            const customerSelect = row.find('.customer-select');
            const supplierSelect = row.find('.supplier-select');
            const employeeSelect = row.find('.employee-select');
            const bankSelect = row.find('.bank-select');



            if (selectedAccount.toLowerCase().includes( 'customer')) {
                supplierSelect.hide(); 
                supplierSelect.next('.select2-container').hide(); 

                employeeSelect.hide(); 
                employeeSelect.next('.select2-container').hide(); 

                bankSelect.hide(); 
                bankSelect.next('.select2-container').hide(); 

                customerSelect.next('.select2-container').show();
                customerSelect.show();

            } else if (selectedAccount.toLowerCase().includes('supplier')) {
                supplierSelect.show();
                supplierSelect.next('.select2-container').show();
              
                employeeSelect.hide(); 
                employeeSelect.next('.select2-container').hide(); 

                bankSelect.hide(); 
                bankSelect.next('.select2-container').hide(); 

                customerSelect.next('.select2-container').hide();
                customerSelect.hide();

                
            } else if (selectedAccount.toLowerCase().includes('employee')) {
                supplierSelect.hide();
                supplierSelect.next('.select2-container').hide();
              
                employeeSelect.show(); 
                employeeSelect.next('.select2-container').show(); 

                bankSelect.hide(); 
                bankSelect.next('.select2-container').hide(); 

                customerSelect.next('.select2-container').hide();
                customerSelect.hide();

            } else if (selectedAccount.toLowerCase().includes('bank')) {
                supplierSelect.hide();
                supplierSelect.next('.select2-container').hide();
              
                employeeSelect.hide(); 
                employeeSelect.next('.select2-container').hide(); 

                bankSelect.show(); 
                bankSelect.next('.select2-container').show(); 

                customerSelect.next('.select2-container').hide();
                customerSelect.hide();
            } 
            else {
            // Ensure all dropdowns remain hidden for any other account
            customerSelect.hide().next('.select2-container').hide();
            supplierSelect.hide().next('.select2-container').hide();
            employeeSelect.hide().next('.select2-container').hide();
            bankSelect.hide().next('.select2-container').hide();
        }
        });

        $('#add-entry').on('click', function () {
            const container = $('#entries-container');
            const index = container.children().length;

    // HTML for the new row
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
                <select name="entries[${index}][customer_id]" class="select2 form-select customer-select" style="display: none;">
                    <option value="" disabled selected>Select Customer</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                    @endforeach
                </select>
                <select name="entries[${index}][supplier_id]" class="select2 form-select supplier-select" style="display: none;">
                    <option value="" disabled selected>Select Supplier</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                    @endforeach
                </select>
                <select name="entries[${index}][employee_id]" class="select2 form-select employee-select" style="display: none;">
                    <option value="" disabled selected>Select Employee</option>
                    @foreach($employees as $employee)
                        <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                    @endforeach
                </select>
                <select name="entries[${index}][bank_id]" class="select2 form-select bank-select" style="display: none;">
                    <option value="" disabled selected>Select Bank</option>
                    @foreach($banks as $bank)
                        <option value="{{ $bank->id }}">{{ $bank->name }}</option>
                    @endforeach
                </select>
            </td>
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

    // Add the new row to the container
    container.append(row);

    // Target only the dropdowns in the new row
    const newRow = container.children().last();

    // Select2 Initialization with Width
    newRow.find('.select2').select2({
        width: 'style' // Automatically resolves to the element's width
    });

    // Hide specific dropdowns in the new row
    newRow.find('.customer-select, .supplier-select, .employee-select, .bank-select').hide();
    newRow.find('.customer-select, .supplier-select, .employee-select, .bank-select').next('.select2-container').hide();


           });

        // Remove row logic
        $(document).on('click', '.remove-entry', function () {
            if (confirm('Are you sure you want to delete this row?')) {
            $(this).closest('tr').remove();
            }
        });

        // Calculate totals dynamically
        $(document).on('input', '.debit-input, .credit-input', function () {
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
        });

        // Validate totals before form submission
        $('form').on('submit', function (e) {
            const totalDebit = parseFloat($('#total-debit').text());
            const totalCredit = parseFloat($('#total-credit').text());

            if (totalDebit !== totalCredit) {
                e.preventDefault();
                alert('Total Debit and Credit must be equal!');
                return; // Stop further execution if validation fails
            }
            // If validation passes, disable the submit button and show spinner
            const submitButton = $('button[type="submit"]');
            submitButton.prop('disabled', true);
            submitButton.html('<i class="spinner-border spinner-border-sm"></i> Saving...');
        });
    });
</script>
<style>
    .select2-container {
        min-width: 150px; /* Minimum width for the dropdown */
    }
    .form-select{
        min-width: 150px; /* Minimum width for the dropdown */
    }
</style>
@endsection
