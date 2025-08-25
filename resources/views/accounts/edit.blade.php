@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Account</h1>
    <!-- Validation Error Messages -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('accounts.update', $account->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Account Name</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $account->name) }}" required>
        </div>
        <div class="mb-3">
            <label for="type" class="form-label">Account Type</label>
            <select class="form-select" id="type" name="type" required>
                <option value="Current Asset" {{ $account->type == 'Current Asset' ? 'selected' : '' }}>Current Asset</option>
                <option value="Fixed Asset" {{ $account->type == 'Fixed Asset' ? 'selected' : '' }}>Fixed Asset</option>
                <option value="Current Liability" {{ $account->type == 'Current Liability' ? 'selected' : '' }}>Current Liability</option>
                <option value="Non-current Liability" {{ $account->type == 'Non-current Liability' ? 'selected' : '' }}>Non-current Liability</option>
                <option value="Equity" {{ $account->type == 'Equity' ? 'selected' : '' }}>Equity</option>
                <option value="Revenue" {{ $account->type == 'Revenue' ? 'selected' : '' }}>Revenue</option>
                <option value="Cost of Revenue" {{ $account->type == 'Cost of Revenue' ? 'selected' : '' }}>Cost of Revenue</option>
                <option value="Expense" {{ $account->type == 'Expense' ? 'selected' : '' }}>Expense</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="code" class="form-label">Account Code</label>
            <input type="text" class="form-control" id="code" name="code" value="{{ old('code', $account->code) }}" required>
        </div>
        <div class="mb-3">
            <label for="parent_id" class="form-label">Parent Account (Optional)</label>
            <select class="form-select" id="parent_id" name="parent_id">
                <option value="">None</option>
                @foreach ($accounts as $parent)
                    <option value="{{ $parent->id }}" {{ $account->parent_id == $parent->id ? 'selected' : '' }}>
                        {{ $parent->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Update Account</button>
        <a href="{{ route('accounts.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
