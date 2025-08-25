<!-- Blade View: accounts/create.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Create New Account</h1>
    <form action="{{ route('accounts.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Account Name</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
        <div class="mb-3">
            <label for="type" class="form-label">Account Type</label>
            <select class="form-select" id="type" name="type" required>
                <option value="Fixed Asset">Fixed Asset</option>
                <option value="Current Asset">Current Asset</option>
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
            <input type="text" class="form-control" id="code" name="code" required>
        </div>
        <div class="mb-3">
            <label for="parent_id" class="form-label">Parent Account (Optional)</label>
            <select class="form-select" id="parent_id" name="parent_id">
                <option value="">None</option>
                @foreach ($accounts as $parent)
                    <option value="{{ $parent->id }}">{{ $parent->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-success">Create Account</button>
        <a href="{{ route('accounts.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection