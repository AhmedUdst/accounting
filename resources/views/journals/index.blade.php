@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Journals</h1>

    <!-- Search Filters -->
    <form id="search-form" class="mb-3">
        <div class="row g-3">
            <!-- Text Search -->
            <div class="col-md-3">
                <input type="text" id="search-input" class="form-control" placeholder="Search by Reference No or Description">
            </div>

            <!-- Status Filter -->
            <div class="col-md-2">
                <select id="status-filter" class="form-select">
                    <option value="">All Status</option>
                    <option value="Posted">Posted</option>
                    <option value="Unposted">Unposted</option>
                </select>
            </div>

            <!-- Date Range -->
            <div class="col-md-3">
                <input type="date" id="start-date" class="form-control" placeholder="Start Date">
            </div>
            <div class="col-md-3">
                <input type="date" id="end-date" class="form-control" placeholder="End Date">
            </div>

            <!-- Total Amount Filter -->
            <div class="col-md-2">
                <input type="number" step="0.01" id="total-amount" class="form-control" placeholder="Total Amount">
            </div>
        </div>
    </form>
    <!-- <link rel="stylesheet" href="{{ url('assets/css/style.css') }}"> -->
    <!-- Create Button -->
    <a href="{{ route('journals.create') }}" class="btn btn-primary mb-3">Create New Journal</a>

    <!-- Journals Table -->
    <table class="table table-striped" id="journals-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Reference No</th>
                <th>Date</th>
                <th>Description</th>
                <th>Status</th>
                <th>Total Debit</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($journals as $journal)
                <tr>
                    <!-- <td>{{ $journal->id }}</td> -->
                     <td>{{ $loop->iteration }}</td>
                    <td class="reference-no">{{ $journal->reference_no }}</td>
                    <td class="date">{{ $journal->date }}</td>
                    <td class="description">{{ $journal->description }}</td>
                    <td class="status">
                        <span class="badge {{ $journal->status ? 'bg-success' : 'bg-secondary' }}">
                            {{ $journal->status ? 'Posted' : 'Unposted' }}
                        </span>
                    </td>
                    <td class="total-debit">
                        {{ $journal->journalEntries->sum('debit') }}
                    </td>
                    <td>
                        <a href="{{ route('journals.edit', $journal) }}" class="btn btn-info btn-sm">Edit</a>
                        <form action="{{ route('journals.destroy', $journal) }}" method="POST" style="display: inline-block;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    
</div>

<script>
    function filterRows() {
        const searchQuery = document.getElementById('search-input').value.toLowerCase();
        const statusFilter = document.getElementById('status-filter').value;
        const startDate = document.getElementById('start-date').value;
        const endDate = document.getElementById('end-date').value;
        const totalAmount = parseFloat(document.getElementById('total-amount').value) || null;

        const rows = document.querySelectorAll('#journals-table tbody tr');

        rows.forEach(row => {
            const referenceNo = row.querySelector('.reference-no').textContent.toLowerCase();
            const description = row.querySelector('.description').textContent.toLowerCase();
            const status = row.querySelector('.status span').textContent.trim();
            const date = row.querySelector('.date').textContent.trim();
            const totalDebit = parseFloat(row.querySelector('.total-debit').textContent.trim()) || 0;

            let matchesSearch = !searchQuery || referenceNo.includes(searchQuery) || description.includes(searchQuery);
            let matchesStatus = !statusFilter || status === statusFilter;
            let matchesDate = (!startDate || new Date(date) >= new Date(startDate)) && 
                              (!endDate || new Date(date) <= new Date(endDate));
            let matchesAmount = !totalAmount || totalDebit === totalAmount;

            if (matchesSearch && matchesStatus && matchesDate && matchesAmount) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    document.getElementById('search-input').addEventListener('input', filterRows);
    document.getElementById('status-filter').addEventListener('change', filterRows);
    document.getElementById('start-date').addEventListener('change', filterRows);
    document.getElementById('end-date').addEventListener('change', filterRows);
    document.getElementById('total-amount').addEventListener('input', filterRows);
</script>
@endsection



<!-- Table Styles -->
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