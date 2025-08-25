@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-lg-3 col-md-6">
        <div class="card text-white bg-primary mb-3">
            <div class="card-header">Total Accounts</div>
            <div class="card-body">
                <h5 class="card-title">{{ $totalAccounts }}</h5>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card text-white bg-success mb-3">
            <div class="card-header">Total Journal</div>
            <div class="card-body">
                <h5 class="card-title">{{ $totalJournal }}</h5>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card text-white bg-info mb-3">
            <div class="card-header">Total Debits</div>
            <div class="card-body">
                <h5 class="card-title">{{ number_format($totalJournal, 2) }}</h5>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card text-white bg-danger mb-3">
            <div class="card-header">Total Credits</div>
            <div class="card-body">
                <h5 class="card-title">{{ number_format($totalJournal, 2) }}</h5>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">Net Balance</div>
            <div class="card-body">
                <h3 class="text-center">{{ number_format($totalJournal, 2) }}</h3>
            </div>
        </div>
    </div>
</div>
@endsection