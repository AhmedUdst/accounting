<!-- resources/views/reports/income_statement.blade.php -->
@extends('layouts.app')

@section('content')
<h1>Income Statement</h1>
<form method="GET" action="{{ route('reports.income_statement') }}">
    <label for="start_date">Start Date:</label>
    <input type="date" id="start_date" name="start_date" value="{{ request('start_date') }}">

    <label for="end_date">End Date:</label>
    <input type="date" id="end_date" name="end_date" value="{{ request('end_date') }}">

    <button type="submit">Filter</button>
</form>

<h2>Revenue</h2>
<ul>
    @foreach($revenue as $rev)
    <li>{{ $rev->name }}: {{ number_format($rev->journalEntries->sum('credit') - $rev->journalEntries->sum('debit'), 2) }}</li>
    @endforeach
</ul>

<h2>Expenses</h2>
<ul>
    @foreach($expenses as $expense)
    <li>{{ $expense->name }}: {{ number_format($expense->journalEntries->sum('debit') - $expense->journalEntries->sum('credit'), 2) }}</li>
    @endforeach
</ul>
@endsection