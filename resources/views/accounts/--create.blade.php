<!-- Blade View: accounts/create.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-3">Create Account</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('accounts.store') }}" method="POST" class="card p-3 shadow-sm">
        @csrf

        <div class="mb-3">
            <label class="form-label" for="name">Name</label>
            <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label" for="type">Type</label>
            <select id="type" name="type" class="form-select" required>
                @php
                    $types = [
                        'Current Asset',
                        'Fixed Asset',
                        'Current Liability',
                        'Non-current Liability',
                        'Equity',
                        'Revenue',
                        'Cost of Revenue',
                        'Expense'
                    ];
                @endphp
                <option value="" disabled {{ old('type') ? '' : 'selected' }}>-- Select Type --</option>
                @foreach ($types as $t)
                    <option value="{{ $t }}" {{ old('type') === $t ? 'selected' : '' }}>{{ $t }}</option>
                @endforeach
            </select>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="code">Code</label>
                <input type="text" id="code" name="code" class="form-control" value="{{ old('code') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="parent_id">Parent (optional)</label>
                <select id="parent_id" name="parent_id" class="form-select">
                    <option value="">-- No Parent (root) --</option>
                    @foreach ($parents as $p)
                        <option value="{{ $p->id }}" {{ old('parent_id') == $p->id ? 'selected' : '' }}>
                            {{ $p->code }} — {{ $p->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-check form-switch my-3">
            <input class="form-check-input" type="checkbox" id="active" name="active" value="1" {{ old('active', true) ? 'checked' : '' }}>
            <label class="form-check-label" for="active">Active</label>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Save</button>
            <a href="{{ route('accounts.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
