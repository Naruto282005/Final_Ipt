<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EXPENSES TRACKER</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .impact-green { background-color: #d1e7dd; color: #0f5132; }
        .impact-red { background-color: #f8d7da; color: #842029; }
        .impact-neutral { background-color: #f8f9fa; color: #666; }
        .type-income { color: green; font-weight: bold; }
        .type-expense { color: red; font-weight: bold; }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-success mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('landing') }}">Expenses Tracker</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="{{ route('transactions.index') }}">Dashboard</a>
                <a class="nav-link" href="{{ route('mission') }}">Our Mission</a>
            </div>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>
</body>
</html>