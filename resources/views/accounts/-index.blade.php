<!-- Combined Chart of Accounts and Account Creation Page -->
@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Chart of Accounts</h1>

    <!-- Account Creation Form -->
    <div class="row">
        <div class="col-md-4">
            <h4>Create New Account</h4>
            <form action="{{ route('accounts.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Account Name</label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Enter account name" required>
                </div>
                <div class="mb-3">
                    <label for="type" class="form-label">Account Type</label>
                    <select class="form-select" id="type" name="type" required>
                        <option value="Current Asset">Current Asset</option>
                        <option value="Fixed Asset">Fixed Asset</option>
                        <option value="Current Liability">Current Liability</option>
                        <option value="Non-current Liability">Non-current Liability</option>
                        <option value="Equity">Equity</option>
                        <option value="Revenue">Revenue</option>
                        <option value="Cost of Revenue">Cost of Revenue</option>
                        <option value="Expense">Expense</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="code" class="form-label">Account Code</label>
                    <input type="text" class="form-control" id="code" name="code" placeholder="Unique code" required>
                </div>
                <div class="mb-3">
                    <label for="parent_id" class="form-label">Parent Account</label>
                    <select class="form-select" id="parent_id" name="parent_id">
                        <option value="">None</option>
                        @foreach ($allAccounts as $parent)
                            <option value="{{ $parent->id }}" style="padding-left: calc(10px * {{ substr_count($parent->path ?? '', '/') }});">
                                {{ str_repeat('— ', substr_count($parent->path ?? '', '/')) }}{{ $parent->name }} (Code: {{ $parent->code }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Create Account</button>
            </form>
        </div>

        <!-- Chart of Accounts Table -->
        <div class="col-md-8">
            <h4>Existing Accounts</h4>
            <div class="mb-3">
                <input type="text" id="search-account" class="form-control" placeholder="Search accounts...">
            </div>
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Account</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($accounts as $account)
                        @include('accounts.partials.account_tree', ['account' => $account, 'level' => 0])
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Table Styles -->
<style>
    table.table {
        border-collapse: collapse;
        width: 100%;
        font-size: 14px;
    }

    table.table th {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        text-align: left;
        font-weight: bold;
        padding: 10px;
    }

    table.table td {
        border: 1px solid #dee2e6;
        padding: 0px;
        vertical-align: middle;
    }

    table.table tbody  {
        background-color:rgb(255, 255, 255);
    }

    table.table tbody tr:hover {
        background-color: #e9ecef;
        cursor: pointer;
    }
</style>

<!-- Autocomplete Search Script -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('search-account');
        const tableRows = document.querySelectorAll('tbody tr');

        searchInput.addEventListener('input', function () {
            const searchTerm = searchInput.value.toLowerCase();

            tableRows.forEach(row => {
                const accountName = row.textContent.toLowerCase();
                if (accountName.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    });
</script>