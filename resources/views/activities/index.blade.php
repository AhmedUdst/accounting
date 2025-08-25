@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Activities</h1>
    <a href="{{ route('activities.create') }}" class="btn btn-primary mb-3">Add Activity</a>
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($activities as $activity)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $activity->name }}</td>
                    <td>
                        <a href="{{ route('activities.edit', $activity->id) }}" class="btn btn-warning">Edit</a>
                        <form action="{{ route('activities.destroy', $activity->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
