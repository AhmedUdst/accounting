<!-- resources/views/reports/balance_sheet.blade.php -->
@extends('layouts.app')

@section('content')
<h1>Balance Sheet</h1>
<form method="GET" action="{{ route('reports.balance_sheet') }}" class="mb-4">
    <label for="start_date">As of:</label>
    <input type="date" id="start_date" name="start_date" value="{{ request('start_date') }}">

    <label for="comparison">Comparison:</label>
    <select id="comparison" name="comparison">
        <option value="none" {{ request('comparison') == 'none' ? 'selected' : '' }}>None</option>
        <option value="previous" {{ request('comparison') == 'previous' ? 'selected' : '' }}>Previous Period</option>
    </select>

    <label for="posted">Entries:</label>
    <select id="posted" name="posted">
        <option value="all" {{ request('posted') == 'all' ? 'selected' : '' }}>All</option>
        <option value="posted" {{ request('posted') == 'posted' ? 'selected' : '' }}>Posted Only</option>
        <option value="unposted" {{ request('posted') == 'unposted' ? 'selected' : '' }}>Unposted Only</option>
    </select>

    <button type="submit" class="btn btn-primary">Generate</button>
</form>

<div class="balance-sheet">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th colspan="2">ASSETS</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Current Assets</td>
                <td></td>
            </tr>
            @foreach($currentAssets as $asset)
            <tr>
                <td>&nbsp;&nbsp;&nbsp;{{ $asset->name }}</td>
                <td>{{ number_format($asset->journalEntries->sum('debit') - $asset->journalEntries->sum('credit'), 2) }}</td>
            </tr>
            @endforeach
            <tr>
                <td>Total Current Assets</td>
                <td>{{ number_format($currentAssets->sum(function ($asset) {
                    return $asset->journalEntries->sum('debit') - $asset->journalEntries->sum('credit');
                }), 2) }}</td>
            </tr>
            <tr>
                <td>Fixed Assets</td>
                <td></td>
            </tr>
            @foreach($fixedAssets as $asset)
            <tr>
                <td>&nbsp;&nbsp;&nbsp;{{ $asset->name }}</td>
                <td>{{ number_format($asset->journalEntries->sum('debit') - $asset->journalEntries->sum('credit'), 2) }}</td>
            </tr>
            @endforeach
            <tr>
                <td>Total Fixed Assets</td>
                <td>{{ number_format($fixedAssets->sum(function ($asset) {
                    return $asset->journalEntries->sum('debit') - $asset->journalEntries->sum('credit');
                }), 2) }}</td>
            </tr>
            <tr>
                <td>Total Assets</td>
                <td>{{ number_format($currentAssets->sum(function ($asset) {
                    return $asset->journalEntries->sum('debit') - $asset->journalEntries->sum('credit');
                }) + $fixedAssets->sum(function ($asset) {
                    return $asset->journalEntries->sum('debit') - $asset->journalEntries->sum('credit');
                }), 2) }}</td>
            </tr>
        </tbody>
        <thead>
            <tr>
                <th colspan="2">LIABILITIES</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Current Liabilities</td>
                <td></td>
            </tr>
            @foreach($liabilities->where('type', 'Current Liability') as $liability)
            <tr>
                <td>&nbsp;&nbsp;&nbsp;{{ $liability->name }}</td>
                <td>{{ number_format($liability->journalEntries->sum('credit') - $liability->journalEntries->sum('debit'), 2) }}</td>
            </tr>
            @endforeach
            <tr>
                <td>Non-current Liabilities</td>
                <td></td>
            </tr>
            @foreach($liabilities->where('type', 'Non-current Liability') as $liability)
            <tr>
                <td>&nbsp;&nbsp;&nbsp;{{ $liability->name }}</td>
                <td>{{ number_format($liability->journalEntries->sum('credit') - $liability->journalEntries->sum('debit'), 2) }}</td>
            </tr>
            @endforeach
            <tr>
                <td>Total Liabilities</td>
                <td>{{ number_format($liabilities->sum(function ($liability) {
                    return $liability->journalEntries->sum('credit') - $liability->journalEntries->sum('debit');
                }), 2) }}</td>
            </tr>
        </tbody>
        <thead>
            <tr>
                <th colspan="2">EQUITY</th>
            </tr>
        </thead>
        <tbody>
            @foreach($equity as $eq)
            <tr>
                <td>&nbsp;&nbsp;&nbsp;{{ $eq->name }}</td>
                <td>{{ number_format($eq->journalEntries->sum('credit') - $eq->journalEntries->sum('debit'), 2) }}</td>
            </tr>
            @endforeach
            <tr>
                <td>Total Equity</td>
                <td>{{ number_format($equity->sum(function ($eq) {
                    return $eq->journalEntries->sum('credit') - $eq->journalEntries->sum('debit');
                }), 2) }}</td>
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <td>LIABILITIES + EQUITY</td>
                <td>{{ number_format($liabilities->sum(function ($liability) {
                    return $liability->journalEntries->sum('credit') - $liability->journalEntries->sum('debit');
                }) + $equity->sum(function ($eq) {
                    return $eq->journalEntries->sum('credit') - $eq->journalEntries->sum('debit');
                }), 2) }}</td>
            </tr>
        </tfoot>
    </table>
</div>
<style>
    table.table {
        border-collapse: collapse;
        width: 100%;
        font-size: 14px;
    }

    table.table th {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        text-align: left;
        font-weight: bold;
        padding: 10px;
    }

    table.table td {
        border: 1px solid #dee2e6;
        padding: 0px;
        vertical-align: middle;
    }

    table.table tbody  {
        background-color:rgb(255, 255, 255);
    }

    table.table tbody tr:hover {
        background-color: #e9ecef;
        cursor: pointer;
    }
</style>
@endsection
