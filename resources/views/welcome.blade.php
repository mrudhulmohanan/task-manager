
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ config('app.name', 'Task Manager') }}</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f8fafc;
            color: #333;
        }

        nav {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            padding: 20px 8%;
        }

        nav a {
            text-decoration: none;
            color: #333;
            padding: 9px 18px;
            border-radius: 5px;
        }

        .register {
            background: #2563eb;
            color: white;
        }

        main {
            min-height: 75vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 20px;
        }

        h1 {
            font-size: 36px;
            margin-bottom: 10px;
        }

        p {
            color: #666;
            font-size: 16px;
        }
    </style>
</head>
<body>

    <nav>
        @auth
            <a href="{{ route('dashboard') }}">Dashboard</a>
        @else
            <a href="{{ route('login') }}">Login</a>

            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="register">
                    Register
                </a>
            @endif
        @endauth
    </nav>

    <main>
        <h1>Task Manager</h1>
        <p>Manage your projects and tasks in one place.</p>
    </main>

</body>
</html>
