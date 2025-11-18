@extends('layout')

@section('content')
<!-- Summary Cards: Showing Income, Expense, and Balance -->
<div class="row mb-4 text-center">
    
    {{-- Card 1: Total Income --}}
    <div class="col-md-4">
        <div class="card border-success shadow-sm">
            <div class="card-header bg-success text-white">Total Income (+)</div>
            <div class="card-body">
                <h3>PHP{{ number_format($totalIncome, 2) }}</h3>
            </div>
        </div>
    </div>
    
    {{-- Card 2: Total Expenses --}}
    <div class="col-md-4">
        <div class="card border-danger shadow-sm">
            <div class="card-header bg-danger text-white">Total Expenses (-)</div>
            <div class="card-body">
                <h3>PHP{{ number_format($totalExpense, 2) }}</h3>
            </div>
        </div>
    </div>
    
    {{-- Card 3: Net Balance --}}
    <div class="col-md-4">
        <div class="card border-primary shadow-sm">
            <div class="card-header bg-primary text-white">Net Balance</div>
            <div class="card-body">
                <h3 class="{{ $balance >= 0 ? 'text-success' : 'text-danger' }}">PHP{{ number_format($balance, 2) }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Transaction History</h3>
    <a href="{{ route('transactions.create') }}" class="btn btn-primary">+ Add Transaction</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-hover shadow-sm bg-white rounded">
    <thead>
        <tr>
            <th>Date</th>
            <th>Title</th>
            <th>Category</th>
            <th>Type</th>
            <th>Amount</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse($transactions as $t)
        <tr>
            <td>{{ $t->date->format('Y-m-d') }}</td>
            <td>{{ $t->title }}</td>
            <td>{{ $t->category->name }}</td>
            <td>
                {{-- Use PHP for the badge label --}}
                <span class="badge bg-{{ $t->type == 'income' ? 'success' : 'danger' }}">
                    {{ ucfirst($t->type) }}
                </span>
            </td>
            {{-- CRUCIAL FIX: Sign must be based on 'type' --}}
            <td class="{{ $t->type == 'income' ? 'text-success' : 'text-danger' }}">
                {{ $t->type == 'income' ? '+' : '-' }}PHP{{ number_format($t->amount, 2) }}
            </td>
            <td>
                <form action="{{ route('transactions.destroy', $t) }}" method="POST">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center text-muted">No transactions tracked yet.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection