<!DOCTYPE html>
<html>

<head>
    <title>Admin Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <!-- Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>

</head>

<body class="bg-light">

    <div class="d-flex">

        <!-- SIDEBAR -->
        <div class="bg-dark text-white p-3" style="width:220px; min-height:100vh;">
            <h4>Admin</h4>

            @php
            $role = auth()->user()->role;
            @endphp

            <ul class="nav flex-column mt-4">

                {{-- DASHBOARD (SEMUA ROLE WEB) --}}
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link text-white">
                        Dashboard
                    </a>
                </li>

                {{-- USER (ADMIN ONLY) --}}
                @if($role === 'admin')
                <li class="nav-item">
                    <a href="{{ route('admin.users.index') }}" class="nav-link text-white">
                        User
                    </a>
                </li>
                @endif

                {{-- ASSESSMENT (KEPSEK + ADMIN) --}}
                @if(in_array($role, ['kepsek','admin']))
                <li class="nav-item">
                    <a href="{{ route('admin.assessments.index') }}" class="nav-link text-white">
                        Assessment
                    </a>
                </li>
                @endif

                {{-- TRACKING (KEPSEK + YAYASAN + ADMIN) --}}
                @if(in_array($role, ['kepsek','yayasan','admin']))
                <li class="nav-item">
                    <a href="{{ route('admin.tracking.index') }}" class="nav-link text-white">
                        Tracking
                    </a>
                </li>
                @endif

                {{-- REPORT (YAYASAN + ADMIN) --}}
                @if(in_array($role, ['yayasan','admin']))
                <li class="nav-item">
                    <a href="{{ route('admin.report.index') }}" class="nav-link text-white">
                        Report
                    </a>
                </li>
                @endif

                {{-- QUESTIONNAIRE (ADMIN ONLY) --}}
                @if($role === 'admin')
                <li class="nav-item">
                    <a href="{{ route('admin.questionnaires.index') }}" class="nav-link text-white">
                        Questionnaire
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.questionnaires.assign') }}" class="nav-link text-white">
                        Assign Questionnaire
                    </a>
                </li>
                @endif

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

<!-- SELECT2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

</html>