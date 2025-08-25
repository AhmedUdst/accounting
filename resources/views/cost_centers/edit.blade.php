@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Cost Center</h1>
    <form action="{{ route('cost_centers.update', $costCenter->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ $costCenter->name }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('cost_centers.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
