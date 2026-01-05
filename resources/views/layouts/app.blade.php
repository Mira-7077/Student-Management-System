<!DOCTYPE html>
<html>
<head>
    <title>Student App</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container d-flex justify-content-between">

        <a class="navbar-brand" href="{{ route('dashboard') }}">
            Student App
        </a>

        <ul class="navbar-nav flex-row gap-3 align-items-center">

            <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('dashboard') }}">
                    Dashboard
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('students.index') }}">
                    Students
                </a>
            </li>

            <li class="nav-item">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">
                        Logout
                    </button>
                </form>
            </li>

        </ul>
    </div>
</nav>


<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>
