<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'QuickServe')</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        header {
            background-color: #0056b3;
            color: white;
            padding: 15px 0;
            text-align: center;
        }

        header h1 {
            margin: 0;
            font-size: 28px;
        }

        header p {
            font-size: 14px;
            margin-top: 5px;
        }

        nav {
            background-color: #003d80;
            text-align: center;
            padding: 10px 0;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
            font-weight: 500;
        }

        nav a:hover {
            text-decoration: underline;
        }

        main {
            flex: 1;
            padding: 40px 10%;
            background-color: #ffffff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 10px;
            margin: 20px auto;
            max-width: 1000px;
        }

        footer {
            background-color: #002b5c;
            color: white;
            text-align: center;
            padding: 10px 0;
            margin-top: auto;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <header>
        <h1>QuickServe</h1>
        <p>Your trusted local service booking system</p>
    </header>

    <nav>
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('about') }}">About</a>
        <a href="{{ route('contact') }}">Contact</a>
        <a href="{{ route('login') }}">Login</a>
        <a href="{{ route('register') }}">Register</a>
        <a href="{{ route('services.index') }}">Services</a>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer>
        © 2025 QuickServe. All rights reserved.
    </footer>
</body>
</html>
