<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - Go Qur'an Portal</title>
    
    <!-- Fonts & Icons -->
    @include('layouts.partials.styles')

    <!-- Premium CSS Layout for Public Portal -->
    <style>
        :root {
            --bg-light: #f8fafc;
            --navbar-height: 80px;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        /* Glassmorphism Navbar */
        .public-header {
            position: sticky;
            top: 0;
            left: 0;
            width: 100%;
            height: var(--navbar-height);
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            z-index: 1000;
            display: flex;
            align-items: center;
            box-sizing: border-box;
            transition: all 0.3s ease;
        }

        .header-container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand-link {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: var(--text-dark);
        }

        .brand-logo {
            height: 40px;
            width: 40px;
            object-fit: contain;
            background-color: white;
            border-radius: 10px;
            padding: 4px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .brand-text {
            display: flex;
            flex-direction: column;
        }

        .brand-title {
            font-size: 20px;
            font-weight: 800;
            letter-spacing: 0.5px;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .brand-tagline {
            font-size: 10px;
            color: #64748b;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 0.5px;
            margin-top: -2px;
        }

        /* Nav menu */
        .public-nav {
            display: flex;
            align-items: center;
            gap: 32px;
        }

        .nav-menu-link {
            text-decoration: none;
            color: #475569;
            font-size: 15px;
            font-weight: 600;
            transition: all 0.2s ease;
            position: relative;
            padding: 8px 0;
        }

        .nav-menu-link:hover, .nav-menu-link.active {
            color: var(--primary-color);
        }

        .nav-menu-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background-color: var(--primary-color);
            transition: width 0.2s ease;
            border-radius: 2px;
        }

        .nav-menu-link:hover::after, .nav-menu-link.active::after {
            width: 100%;
        }

        /* CTA Login Button */
        .btn-cta-login {
            background: var(--primary-gradient);
            color: white !important;
            padding: 10px 24px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 14.5px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 14px rgba(99, 102, 241, 0.25);
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
            cursor: pointer;
        }

        .btn-cta-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.35);
        }

        .btn-cta-login:active {
            transform: translateY(0);
        }

        /* Main Area */
        .public-main {
            flex-grow: 1;
            box-sizing: border-box;
        }

        /* Minimal Footer */
        .public-footer {
            background-color: #ffffff;
            border-top: 1px solid #e2e8f0;
            padding: 40px 0;
            margin-top: 60px;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .footer-copy {
            font-size: 14px;
            color: #64748b;
            font-weight: 500;
        }

        .footer-links {
            display: flex;
            gap: 24px;
        }

        .footer-link-item {
            text-decoration: none;
            color: #64748b;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .footer-link-item:hover {
            color: var(--primary-color);
        }

        @media (max-width: 768px) {
            .public-nav {
                gap: 16px;
            }
            .footer-container {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- Header / Navbar -->
    <header class="public-header">
        <div class="header-container">
            <!-- Brand Info -->
            <a href="{{ route('landing') }}" class="brand-link">
                <img src="{{ asset('logo2.png') }}" alt="Logo" class="brand-logo">
                <div class="brand-text">
                    <span class="brand-title">Go Qur'an</span>
                    <span class="brand-tagline">Portal Ibadah & Artikel</span>
                </div>
            </a>

            <!-- Navigation Links -->
            <nav class="public-nav">
                <a href="{{ route('landing') }}" class="nav-menu-link {{ Route::is('landing') ? 'active' : '' }}">Beranda</a>
                
                @if(auth()->check())
                    <a href="{{ route('dashboard') }}" class="btn-cta-login">
                        <i class="bi bi-grid-fill"></i> Dasbor
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn-cta-login">
                        <i class="bi bi-box-arrow-in-right"></i> Masuk
                    </a>
                @endif
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="public-main">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="public-footer">
        <div class="footer-container">
            <div class="footer-copy">
                &copy; {{ date('Y') }} Go Qur'an. Hak Cipta Dilindungi.
            </div>
            <div class="footer-links">
                <a href="{{ route('landing') }}" class="footer-link-item">Beranda</a>
                <a href="{{ route('login') }}" class="footer-link-item">Login Management</a>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    @yield('scripts')

</body>
</html>
