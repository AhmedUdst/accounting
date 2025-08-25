<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AccountController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FinancialStatementsController;
use App\Http\Controllers\CostCenterController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\BankController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\BranchController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/



Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index');

// Route for displaying the Chart of Accounts
Route::get('/accounts', [AccountController::class, 'index'])->name('accounts.index');
Route::get('/accounts/search', [AccountController::class, 'search'])->name('accounts.search');
// Other resource routes for creating, editing, updating, and deleting accounts
Route::resource('accounts', AccountController::class)->except(['index']);

Route::resource('journals', JournalController::class);

Route::get('/reports/balance-sheet', [FinancialStatementsController::class, 'balanceSheet'])->name('reports.balance_sheet');
Route::get('/reports/income-statement', [FinancialStatementsController::class, 'incomeStatement'])->name('reports.income_statement');
Route::get('/reports/trial-balance', [FinancialStatementsController::class, 'trialBalance'])->name('reports.trial_balance');
Route::get('/reports/cash-flow', [FinancialStatementsController::class, 'cashFlow'])->name('reports.cash_flow');

Route::resource('cost_centers', CostCenterController::class);
Route::resource('activities', ActivityController::class);
Route::resource('banks', BankController::class);

Route::resource('branches', BranchController::class);
Route::resource('employees', EmployeeController::class);
Route::resource('suppliers', SupplierController::class);
Route::resource('customers', CustomerController::class);


Route::resource('banks', BankController::class);
