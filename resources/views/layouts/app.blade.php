<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Task Manager')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
        }

        .sidebar {
            min-height: 100vh;
            background: #ffffff;
            border-right: 1px solid #dee2e6;
        }

        .sidebar .nav-link {
            color: #495057;
            padding: 12px 20px;
            font-weight: 500;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: #e9ecef;
            color: #0d6efd;
            border-radius: 6px;
        }

        .content-wrapper {
            padding: 25px;
        }

        .navbar {
            background: #ffffff;
            border-bottom: 1px solid #dee2e6;
        }

        .card {
            border: none;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .08);
        }
    </style>

    @stack('styles')
</head>

<body>

    <div class="container-fluid">
        <div class="row">
            <!-- Side Bar-->
            @include('layouts.sidebar')

            <!-- Main Content -->
            <div class="col-md-10 p-0">

                <!-- Top Navbar -->
                @include('layouts.navbar')

                <div class="content-wrapper">

                    @if (session('success'))
                        <div id="success-alert" class="alert alert-success">
                            {{ session('success') }}
                        </div>

                        <script>
                            setTimeout(() => {
                                document.getElementById('success-alert')?.remove();
                            }, 3000); // 3000 ms = 3 seconds
                        </script>
                    @endif

                    @yield('content')

                </div>

            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>

</html>
