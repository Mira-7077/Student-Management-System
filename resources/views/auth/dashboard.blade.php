{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Welcome to dashbaord.</h1>
    <form action="{{ route('logout') }}" method="post">
        @csrf
        <button type="submit">logout</button>
    </form>
</body>
</html> --}}

@extends('layouts.app')

@section('content')

<div class="p-4 rounded" style="background:#f1f5f9;">

    <h3 class="mb-2">
        Welcome, {{ auth()->user()->name ?? 'User' }} 
    </h3>

    <p class="text-muted">
        This is your student management dashboard.
    </p>

    <div class="row mt-4">

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6>Total Students</h6>
                    <h3>{{ \App\Models\Student::count() }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6>Your Email</h6>
                    <p>{{ auth()->user()->email }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6>Today</h6>
                    <p>{{ date('l, d M Y') }}</p>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection

