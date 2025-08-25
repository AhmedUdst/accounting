@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Bank</h1>
    <form action="{{ route('banks.update', $bank->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ $bank->name }}" required>
        </div>
        <div class="mb-3">
            <label for="account_number" class="form-label">Account Number</label>
            <input type="text" name="account_number" id="account_number" class="form-control" value="{{ $bank->account_number }}">
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('banks.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
