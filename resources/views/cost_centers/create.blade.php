@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Create Cost Center</h1>
    <form action="{{ route('cost_centers.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" name="name" id="name" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Save</button>
        <a href="{{ route('cost_centers.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
