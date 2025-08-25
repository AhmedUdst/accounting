@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Account</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('accounts.update', $account->id) }}" method="POST" class="card p-3 shadow-sm">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Account Name</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $account->name) }}" required>
        </div>
        <div class="mb-3">
            <label for="type" class="form-label">Account Type</label>
            <select class="form-select" id="type" name="type" required>
                @php
                    $types = ['Current Asset','Fixed Asset','Current Liability','Non-current Liability','Equity','Revenue','Cost of Revenue','Expense'];
                @endphp
                @foreach($types as $t)
                    <option value="{{ $t }}" {{ $account->type == $t ? 'selected' : '' }}>{{ $t }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="code" class="form-label">Account Code</label>
            <input type="text" class="form-control" id="code" name="code" value="{{ old('code', $account->code) }}" required>
        </div>
        <div class="mb-3">
            <label for="parent_id" class="form-label">Parent Account</label>
            <select class="form-select" id="parent_id" name="parent_id">
                <option value="">None</option>
                @foreach ($parents as $p)
                    <option value="{{ $p->id }}" {{ $account->parent_id == $p->id ? 'selected' : '' }}>
                        {{ $p->code }} - {{ $p->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="form-check form-switch my-3">
            <input class="form-check-input" type="checkbox" id="active" name="active" value="1" {{ $account->active ? 'checked' : '' }}>
            <label class="form-check-label" for="active">Active</label>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('accounts.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
