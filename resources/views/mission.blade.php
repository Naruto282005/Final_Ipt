@extends('layout')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h2 class="card-title">Our Mission</h2>
        <hr>
        <p>At EcoWallet, we believe that every dollar you spend is a vote for the kind of world you want to live in.</p>
        <p>We categorize your transactions into three impact levels:</p>
        <ul>
            <li class="text-success"><strong>Green:</strong> Supports sustainability (e.g., public transit, local produce).</li>
            <li class="text-danger"><strong>Red:</strong> High carbon footprint (e.g., fossil fuels, fast fashion).</li>
            <li class="text-muted"><strong>Neutral:</strong> Essential services with moderate impact.</li>
        </ul>
    </div>
</div>
@endsection