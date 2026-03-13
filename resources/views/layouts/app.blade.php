<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ICST 2026 — International Conference on Sustainable Tourism')</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;700&family=Cormorant+Garamond:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
</head>
<body>
    @yield('content')

    <footer>
        <div class="footer-logo"><strong>ICST</strong> 2026 · Makassar</div>
        <div class="footer-copy">© 2026 International Conference on Sustainable Tourism. All rights reserved.</div>
        <div class="footer-social">
            <a href="#">in</a>
            <a href="#">tw</a>
            <a href="#">ig</a>
        </div>
    </footer>

    <script src="{{ asset('js/script.js') }}"></script>
    @stack('scripts')
</body>
</html>
