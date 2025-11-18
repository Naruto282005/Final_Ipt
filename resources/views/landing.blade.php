@extends('layout')

@section('content')
<div class="text-center py-5">
    <h1 class="display-4 fw-bold text-success">Finance Meets Sustainability</h1>
    <p class="lead mb-4">Track your income, expenses, and your carbon footprint in one place.</p>
    <a href="{{ route('transactions.index') }}" class="btn btn-success btn-lg">Go to Dashboard</a>
    <a href="{{ route('mission') }}" class="btn btn-outline-dark btn-lg ms-2">Learn More</a>
</div>
@endsection
