<!-- Combined Chart of Accounts and Account Creation Page -->
@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Chart of Accounts</h1>

    <div class="row">
        <div class="col-md-4">
            <h4>Create New Account</h4>
            <form action="{{ route('accounts.store') }}" method="POST" class="card p-3 shadow-sm">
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
                        @foreach ($parents as $parent)
                            <option value="{{ $parent->id }}" style="padding-left: {{ 10 * substr_count($parent->path ?? '', '/') }}px;">
                                {{ str_repeat('— ', substr_count($parent->path ?? '', '/')) }}{{ $parent->code }} - {{ $parent->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-check form-switch my-3">
                    <input class="form-check-input" type="checkbox" id="active" name="active" value="1" checked>
                    <label class="form-check-label" for="active">Active</label>
                </div>
                <button type="submit" class="btn btn-success">Create Account</button>
            </form>
        </div>

        <!-- Chart of Accounts Table -->
        <div class="col-md-8">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($roots as $account)
                        @include('accounts.partials.account_tree', ['account' => $account, 'level' => 0])
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
