<!-- resources/views/reports/cash_flow.blade.php -->
@extends('layouts.app')

@section('content')
<h1>Cash Flow Statement</h1>
<form method="GET" action="{{ route('reports.cash_flow') }}">
    <label for="start_date">Start Date:</label>
    <input type="date" id="start_date" name="start_date" value="{{ request('start_date') }}">

    <label for="end_date">End Date:</label>
    <input type="date" id="end_date" name="end_date" value="{{ request('end_date') }}">

    <button type="submit">Filter</button>
</form>

<table border="1">
    <thead>
        <tr>
            <th>Name</th>
            <th>Cash Inflow</th>
            <th>Cash Outflow</th>
        </tr>
    </thead>
    <tbody>
        @foreach($cashFlows as $cashFlow)
        <tr>
            <td>{{ $cashFlow['name'] }}</td>
            <td>{{ number_format($cashFlow['cash_inflow'], 2) }}</td>
            <td>{{ number_format($cashFlow['cash_outflow'], 2) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
