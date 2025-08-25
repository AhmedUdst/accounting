@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Banks</h1>
    <a href="{{ route('banks.create') }}" class="btn btn-primary mb-3">Add Bank</a>
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Account Number</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($banks as $bank)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $bank->name }}</td>
                    <td>{{ $bank->account_number }}</td>
                    <td>
                        <a href="{{ route('banks.edit', $bank->id) }}" class="btn btn-warning">Edit</a>
                        <form action="{{ route('banks.destroy', $bank->id) }}" method="POST" style="display:inline-block;">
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
