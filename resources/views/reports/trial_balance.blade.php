<!-- resources/views/reports/trial_balance.blade.php -->
@extends('layouts.app')

@section('content')
<h1>Trial Balance</h1>
<form method="GET" action="{{ route('reports.trial_balance') }}">
    <label for="start_date">Start Date:</label>
    <input type="date" id="start_date" name="start_date" value="{{ request('start_date') }}">

    <label for="end_date">End Date:</label>
    <input type="date" id="end_date" name="end_date" value="{{ request('end_date') }}">

    <label for="previous_start_date">Previous Start Date:</label>
    <input type="date" id="previous_start_date" name="previous_start_date" value="{{ request('previous_start_date') }}">

    <label for="previous_end_date">Previous End Date:</label>
    <input type="date" id="previous_end_date" name="previous_end_date" value="{{ request('previous_end_date') }}">

    <button type="submit">Filter</button>
</form>

<table border="1">
    <thead>
        <tr>
            <th>Name</th>
            <th>Type</th>
            <th>Debit</th>
            <th>Credit</th>
        </tr>
    </thead>
    <tbody>
        @foreach($trialBalance as $account)
        <tr>
            <td>{{ $account['name'] }}</td>
            <td>{{ $account['type'] }}</td>
            <td>{{ number_format($account['debit'], 2) }}</td>
            <td>{{ number_format($account['credit'], 2) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

@if(isset($previousTrialBalance))
<h2>Previous Trial Balance</h2>
<table border="1">
    <thead>
        <tr>
            <th>Name</th>
            <th>Type</th>
            <th>Debit</th>
            <th>Credit</th>
        </tr>
    </thead>
    <tbody>
        @foreach($previousTrialBalance as $account)
        <tr>
            <td>{{ $account['name'] }}</td>
            <td>{{ $account['type'] }}</td>
            <td>{{ number_format($account['debit'], 2) }}</td>
            <td>{{ number_format($account['credit'], 2) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endif
@endsection