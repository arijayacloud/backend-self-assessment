<!DOCTYPE html>
<html>

<head>
    <title>Admin Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="d-flex">

        <!-- SIDEBAR -->
        <div class="bg-dark text-white p-3" style="width:220px; min-height:100vh;">
            <h4>Admin</h4>

            <ul class="nav flex-column mt-4">
                <li class="nav-item"><a href="/admin/dashboard" class="nav-link text-white">Dashboard</a></li>
                <li class="nav-item"><a href="/admin/users" class="nav-link text-white">User</a></li>
                <li class="nav-item"><a href="/admin/assessments" class="nav-link text-white">Assessment</a></li>
                <li class="nav-item"><a href="/admin/report" class="nav-link text-white">Report</a></li>
                <li class="nav-item"><a href="/admin/questionnaires" class="nav-link text-white">Questionnaire</a></li>
                <a href="/admin/questionnaires/assign" class="nav-link text-white">
                    Assign Questionnaire
                </a>
            </ul>

            <form method="POST" action="{{ route('admin.logout') }}" class="mt-4">
                @csrf
                <button class="btn btn-danger w-100">Logout</button>
            </form>
        </div>

        <!-- MAIN -->
        <div class="flex-grow-1 p-4">

            <div class="d-flex justify-content-between mb-4">
                <h3>@yield('title')</h3>
                <div>{{ auth()->user()->name }}</div>
            </div>

            @yield('content')

        </div>

    </div>

</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</html>