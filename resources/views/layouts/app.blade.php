<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Laravel Blade Example')</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f9f9f9;
            margin: 0;
            padding: 0;
        }
        header {
            background: #333;
            color: white;
            padding: 15px;
            text-align: center;
        }
        footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 10px;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
        a {
            color: #ffcc00;
            text-decoration: none;
            margin: 0 10px;
        }
        footer p {
            font-size: 16px;
            line-height: 1.5;
            color: beige;
        }
        main {
            padding: 20px;
        }
    </style>
    @stack('styles')
</head>
<body>

    <header>
        <h2>Test Enviorment</h2>
        <nav>
            <a href="{{ route('info') }}" >Info</a> |
            <a href="{{ route('students') }}">Students</a> |
            <a href="{{ route('product') }}">Product</a> |
            <a href="{{ route('profile') }}">Profile</a> |
            <a href="{{ route('contact') }}">Contact</a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>&copy; {{ date('Y') }} Shayan | Laravel Blade Demo</p>
    </footer>

    @stack('scripts')
</body>
</html>