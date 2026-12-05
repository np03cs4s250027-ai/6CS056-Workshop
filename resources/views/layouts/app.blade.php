<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Laravel Workshop 4')</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f4f4;
        }

        nav {
            background: #222;
            padding: 15px;
        }

        nav a {
            color: white;
            margin-right: 20px;
            text-decoration: none;
        }

        main {
            max-width: 1000px;
            margin: 30px auto;
            background: white;
            padding: 25px;
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #555;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        input, textarea, select {
            width: 100%;
            padding: 9px;
            margin: 5px 0 15px;
            box-sizing: border-box;
        }

        button, .btn {
            padding: 8px 14px;
            cursor: pointer;
        }

        .alert {
            padding: 12px;
            margin-bottom: 15px;
            background: #e5f5e8;
        }

        .error {
            color: red;
        }
    </style>
</head>

<body>

    <nav>
        @auth
            <a href="{{ route('students.index') }}">Students</a>
            <a href="{{ route('courses.index') }}">Courses</a>

            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit">Logout</button>
            </form>
        @endauth

        @guest
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Register</a>
        @endguest
    </nav>

    <main>

        <x-alert.message />

        @yield('content')

    </main>

    <footer>
        Laravel Workshop 4 - Authentication and Authorization
    </footer>

</body>
</html>
