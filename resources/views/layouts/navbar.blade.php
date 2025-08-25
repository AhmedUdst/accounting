<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('dashboard.index') }}">Accounting</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('dashboard.index') }}">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('accounts.index') }}">Accounts</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('journals.index') }}">Journals</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('reports.trial_balance') }}">Trial Balance</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('reports.income_statement') }}">Income Statement</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('reports.balance_sheet') }}">Balance Sheet</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('reports.cash_flow') }}">Cash Flow</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('cost_centers.index') }}">Cost Centers</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('activities.index') }}">Activities</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('banks.index') }}">Banks</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('branches.index') }}">Branches</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('employees.index') }}">Employees</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('suppliers.index') }}">Suppliers</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('customers.index') }}">Customers</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<style>
.navbar {
    position: fixed;
    top: 0;
    width: 100%;
    z-index: 1000; /* Ensures navbar stays above all content */
    background-color:rgb(24, 203, 235); /* Adjust as per design */
    box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.1); /* Optional shadow for clarity */
}

body {
    padding-top: 70px; /* Prevents content from being hidden under the fixed navbar */
}
</style>
