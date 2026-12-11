<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'PT. TAISIR BARA LAKSANA – Produsen dan eksportir arang briket tempurung kelapa alami (100% Coconut Shell Charcoal Briquettes) kualitas ekspor untuk shisha, hookah, dan BBQ.')">
    <meta name="keywords" content="arang briket kelapa, briket batok kelapa, coconut charcoal briquettes, shisha briquette, hookah charcoal, briket bbq, PT. TAISIR BARA LAKSANA, briket indonesia">
    <meta property="og:title" content="@yield('title', 'PT. TAISIR BARA LAKSANA') | Arang Briket Kelapa Premium">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <title>@yield('title', 'PT. TAISIR BARA LAKSANA – Premium Coconut Charcoal Briquettes Manufacturer')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Base Reset & Variables */
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --color-primary: #0D1013;
            --color-accent: #C82333;
            --color-accent-dark: #991B1B;
            --color-accent-light: #E03140;
            --color-gold: #D4AF37;
            --color-gold-light: #F3C966;
            --color-ivory: #F8F6F0;
            --font-body: 'Inter', sans-serif;
            --font-display: 'Playfair Display', serif;
        }

        body {
            font-family: var(--font-body);
            background-color: #0D1013;
            color: #1E293B;
            overflow-x: hidden;
            line-height: 1.6;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        ul, ol {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        /* NAVBAR STYLES (CRITICAL) */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            background: rgba(13, 16, 19, 0.96);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(200, 35, 51, 0.25);
            padding: 0.85rem 0;
            transition: all 0.3s ease;
        }

        .navbar.scrolled {
            padding: 0.65rem 0;
            background: rgba(13, 16, 19, 0.98);
            box-shadow: 0 6px 30px rgba(0, 0, 0, 0.6);
            border-bottom: 1px solid rgba(200, 35, 51, 0.45);
        }

        .navbar-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 2rem;
        }

        .navbar-logo {
            display: flex;
            align-items: center;
            text-decoration: none;
        }

        .navbar-logo-img {
            height: 48px;
            width: auto;
            object-fit: contain;
            display: block;
            transition: transform 0.25s ease;
        }

        .navbar-logo:hover .navbar-logo-img {
            transform: scale(1.03);
        }

        .navbar-nav {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .nav-link {
            padding: 0.55rem 1.15rem;
            font-size: 0.925rem;
            font-weight: 600;
            color: rgba(248, 246, 240, 0.85);
            border-radius: 999px;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-block;
        }

        .nav-link:hover, .nav-link.active {
            color: #F3C966;
            background: rgba(200, 35, 51, 0.18);
        }

        .nav-link.active {
            border: 1px solid rgba(212, 175, 55, 0.35);
        }

        .navbar-cta {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.75rem;
            font-size: 0.9rem;
            font-weight: 700;
            border-radius: 999px;
            transition: all 0.25s ease;
            cursor: pointer;
            text-decoration: none;
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #C82333 0%, #991B1B 100%);
            color: #FFFFFF;
            box-shadow: 0 4px 18px rgba(200, 35, 51, 0.45);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(200, 35, 51, 0.65);
            color: #FFFFFF;
            background: linear-gradient(135deg, #DC2626 0%, #A71D2A 100%);
        }

        .btn-outline {
            border: 2px solid rgba(212, 175, 55, 0.5);
            color: #F8F6F0;
            background: transparent;
        }

        .btn-outline:hover {
            border-color: #D4AF37;
            color: #F3C966;
            background: rgba(212, 175, 55, 0.15);
            transform: translateY(-2px);
        }

        .btn-outline-dark {
            border: 2px solid #0D1013;
            color: #0D1013;
            background: transparent;
        }

        .btn-outline-dark:hover {
            background: #0D1013;
            color: #FFFFFF;
            transform: translateY(-2px);
        }

        .btn-sm {
            padding: 0.55rem 1.25rem;
            font-size: 0.85rem;
        }

        .btn-lg {
            padding: 0.95rem 2.2rem;
            font-size: 1rem;
        }

        .navbar-toggle {
            display: none;
            width: 40px;
            height: 40px;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 5px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.1);
            cursor: pointer;
            border: none;
        }

        .navbar-toggle span {
            display: block;
            width: 22px;
            height: 2px;
            background: #FFFFFF;
            border-radius: 999px;
            transition: all 0.3s ease;
        }

        @media (max-width: 992px) {
            .navbar-nav, .navbar-cta .btn {
                display: none;
            }
            .navbar-toggle {
                display: flex;
            }
        }

        /* Mobile Nav Overlay */
        .mobile-nav-overlay {
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: rgba(13, 16, 19, 0.98);
            backdrop-filter: blur(25px);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 1.5rem;
            transform: translateX(100%);
            transition: transform 0.4s cubic-bezier(0.77, 0, 0.175, 1);
        }
        .mobile-nav-overlay.open { transform: translateX(0); }
        .mobile-nav-link {
            font-size: 1.75rem;
            font-weight: 700;
            color: rgba(248, 246, 240, 0.8);
            font-family: 'Playfair Display', serif;
            transition: color 0.3s;
            text-decoration: none;
        }
        .mobile-nav-link:hover, .mobile-nav-link.active { color: #D4AF37; }
        .mobile-nav-close {
            position: absolute;
            top: 2rem;
            right: 2rem;
            width: 44px;
            height: 44px;
            background: rgba(255,255,255,0.1);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            border: none;
        }

        /* Back to top */
        .back-to-top {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #C82333, #D4AF37);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.25rem;
            box-shadow: 0 4px 20px rgba(200, 35, 51, 0.45);
            cursor: pointer;
            z-index: 100;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.3s ease;
            border: none;
        }
        .back-to-top.visible {
            opacity: 1;
            transform: translateY(0);
        }
        .back-to-top:hover { transform: translateY(-4px); box-shadow: 0 8px 30px rgba(200, 35, 51, 0.6); }

        /* Toast notification */
        .toast {
            position: fixed;
            bottom: 2rem;
            left: 50%;
            transform: translateX(-50%) translateY(100px);
            background: #16191E;
            color: #F8F6F0;
            padding: 0.875rem 1.5rem;
            border-radius: 999px;
            font-size: 0.9rem;
            font-weight: 500;
            border-left: 4px solid #C82333;
            box-shadow: 0 10px 40px rgba(0,0,0,0.4);
            z-index: 9999;
            transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .toast.show { transform: translateX(-50%) translateY(0); }
    </style>
</head>
<body>

    <!-- Mobile Nav Overlay -->
    <div class="mobile-nav-overlay" id="mobileNav">
        <button class="mobile-nav-close" id="mobileNavClose" aria-label="Tutup menu">✕</button>
        <div style="margin-bottom:1.5rem; text-align:center;">
            <img src="{{ asset('images/logo-transparent.png') }}" alt="TAISIR BARA LAKSANA" style="height:54px; width:auto; object-fit:contain;">
        </div>
        <a href="{{ url('/') }}" class="mobile-nav-link {{ request()->is('/') ? 'active' : '' }}">Beranda</a>
        <a href="{{ url('/katalog') }}" class="mobile-nav-link {{ request()->is('katalog') || request()->is('services') ? 'active' : '' }}">Katalog Produk</a>
        <a href="{{ url('/informasi') }}" class="mobile-nav-link {{ request()->is('informasi') || request()->is('projects') ? 'active' : '' }}">Proses & Kualitas</a>
        <a href="{{ url('/about') }}" class="mobile-nav-link {{ request()->is('about') ? 'active' : '' }}">Tentang Kami</a>
        <a href="{{ url('/contact') }}" class="mobile-nav-link {{ request()->is('contact') ? 'active' : '' }}">Kontak & RFQ</a>
    </div>

    <!-- NAVBAR -->
    <nav class="navbar" id="navbar" role="navigation" aria-label="Navigasi utama">
        <div class="container">
            <div class="navbar-inner">
                <!-- Logo -->
                <a href="{{ url('/') }}" class="navbar-logo" aria-label="PT. TAISIR BARA LAKSANA - Beranda">
                    <img src="{{ asset('images/logo-transparent.png') }}" alt="PT. TAISIR BARA LAKSANA" class="navbar-logo-img">
                </a>

                <!-- Desktop Nav -->
                <ul class="navbar-nav" role="menubar">
                    <li role="none"><a href="{{ url('/') }}" class="nav-link {{ request()->is('/') ? 'active' : '' }}" role="menuitem">Beranda</a></li>
                    <li role="none"><a href="{{ url('/katalog') }}" class="nav-link {{ request()->is('katalog') || request()->is('services') ? 'active' : '' }}" role="menuitem">Katalog Produk</a></li>
                    <li role="none"><a href="{{ url('/informasi') }}" class="nav-link {{ request()->is('informasi') || request()->is('projects') ? 'active' : '' }}" role="menuitem">Proses & Kualitas</a></li>
                    <li role="none"><a href="{{ url('/about') }}" class="nav-link {{ request()->is('about') ? 'active' : '' }}" role="menuitem">Tentang Kami</a></li>
                    <li role="none"><a href="{{ url('/contact') }}" class="nav-link {{ request()->is('contact') ? 'active' : '' }}" role="menuitem">Kontak</a></li>
                </ul>

                <!-- CTA + Toggle -->
                <div class="navbar-cta">
                    <a href="{{ url('/contact') }}" class="btn btn-primary btn-sm">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.81a19.79 19.79 0 01-3.07-8.63A2 2 0 012 0h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                        Minta Sampel / RFQ
                    </a>
                    <button class="navbar-toggle" id="navToggle" aria-label="Buka menu" aria-expanded="false">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- PAGE CONTENT -->
    <main style="padding-top: 72px;">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="footer" role="contentinfo" style="background:#090B0E; border-top:1px solid rgba(200,35,51,0.25);">
        <div class="container">
            <div class="footer-main">
                <!-- Brand -->
                <div class="footer-brand">
                    <div style="margin-bottom:1.25rem;">
                        <img src="{{ asset('images/logo-transparent.png') }}" alt="TAISIR BARA LAKSANA" style="height:52px; width:auto; object-fit:contain;">
                    </div>
                    <p class="footer-brand-desc">
                        PT. TAISIR BARA LAKSANA adalah produsen dan eksportir resmi arang briket tempurung kelapa alami (100% Natural Coconut Shell Charcoal Briquettes). Kami menghadirkan briket ramah lingkungan bersertifikasi ekspor internasional untuk shisha/hookah, BBQ, dan bahan bakar biomassa bersih.
                    </p>
                    <div class="footer-social">
                        <a href="https://wa.me/6281288997700" target="_blank" rel="noopener" class="footer-social-link" aria-label="WhatsApp" style="border-color:rgba(212,175,55,0.3); color:#D4AF37;">
                            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                        </a>
                        <a href="#" class="footer-social-link" aria-label="LinkedIn" style="border-color:rgba(212,175,55,0.3); color:#D4AF37;">
                            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                        </a>
                        <a href="#" class="footer-social-link" aria-label="Instagram" style="border-color:rgba(212,175,55,0.3); color:#D4AF37;">
                            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                        </a>
                    </div>
                </div>
                    <p class="footer-brand-desc">
                        PT. TAISIR BARA LAKSANA adalah produsen dan eksportir resmi arang briket tempurung kelapa alami (100% Natural Coconut Shell Charcoal Briquettes). Kami menghadirkan briket ramah lingkungan bersertifikasi ekspor internasional untuk shisha/hookah, BBQ, dan bahan bakar biomassa bersih.
                    </p>
                    <div class="footer-social">
                        <a href="https://wa.me/6281288997700" target="_blank" rel="noopener" class="footer-social-link" aria-label="WhatsApp">
                            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                        </a>
                        <a href="#" class="footer-social-link" aria-label="LinkedIn">
                            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                        </a>
                        <a href="#" class="footer-social-link" aria-label="Instagram">
                            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Links 1 -->
                <div>
                    <h3 class="footer-col-title">Navigasi Utama</h3>
                    <ul class="footer-links">
                        <li><a href="{{ url('/') }}" class="footer-link">Beranda</a></li>
                        <li><a href="{{ url('/katalog') }}" class="footer-link">Katalog Produk Briket</a></li>
                        <li><a href="{{ url('/informasi') }}" class="footer-link">Proses & Standar Kualitas</a></li>
                        <li><a href="{{ url('/about') }}" class="footer-link">Tentang Pabrik Kami</a></li>
                        <li><a href="{{ url('/contact') }}" class="footer-link">Hubungi Kami & RFQ</a></li>
                    </ul>
                </div>

                <!-- Links 2 -->
                <div>
                    <h3 class="footer-col-title">Produk Briket</h3>
                    <ul class="footer-links">
                        <li><a href="{{ url('/katalog') }}#shisha" class="footer-link">Briket Shisha Platinum Cube</a></li>
                        <li><a href="{{ url('/katalog') }}#bbq" class="footer-link">Briket Hexagonal BBQ Premium</a></li>
                        <li><a href="{{ url('/katalog') }}#sawdust" class="footer-link">Sawdust Charcoal Briquette</a></li>
                        <li><a href="{{ url('/katalog') }}#finger" class="footer-link">Finger & Kaloud Cut Hookah</a></li>
                        <li><a href="{{ url('/katalog') }}#oem" class="footer-link">Layanan OEM / Private Label</a></li>
                    </ul>
                </div>

                <!-- Links 3 -->
                <div>
                    <h3 class="footer-col-title">Kontak & Ekspor</h3>
                    <ul class="footer-links" style="gap: 1rem;">
                        <li style="font-size:0.85rem; color: #64748B; line-height:1.6;">
                            📍 <strong>Pabrik & Warehouse:</strong><br>Kawasan Industri Agro Terpadu, Jawa Timur, Indonesia
                        </li>
                        <li style="font-size:0.85rem; color: #64748B; line-height:1.6;">
                            📍 <strong>Kantor Pemasaran:</strong><br>Jakarta Pusat, DKI Jakarta 10220
                        </li>
                        <li>
                            <a href="https://wa.me/6282322449753" target="_blank" rel="noopener" class="footer-link">📱 WhatsApp: +62 823-2244-9753</a>
                        </li>
                        <li>
                            <a href="mailto:taisirbaralaksana@gmail.com" class="footer-link">✉ taisirbaralaksana@gmail.com</a>
                        </li>
                        <li style="font-size:0.85rem; color: #64748B;">
                            🕐 Ekspor & Layanan: Senin – Sabtu (08.00 – 18.00 WIB)
                        </li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p class="footer-bottom-text">
                    © {{ date('Y') }} PT. TAISIR BARA LAKSANA (TAISIR Charcoal & Briquettes). All Rights Reserved. 100% Eco-Friendly Indonesian Coconut Shell Briquettes.
                </p>
                <div class="footer-bottom-links">
                    <a href="{{ url('/informasi') }}" class="footer-bottom-link">Sertifikasi SHTC / MSDS</a>
                    <a href="{{ url('/katalog') }}" class="footer-bottom-link">Spesifikasi Lab COA</a>
                    <a href="{{ url('/contact') }}" class="footer-bottom-link">Konsultasi Ekspor</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/6281288997700?text=Halo%20PT%20TAISIR%20Bara%20Laksana,%20saya%20tertarik%20dengan%20katalog%20arang%20briket%20dan%20ingin%20meminta%20penawaran%20harga%20/%20sampel." target="_blank" rel="noopener" class="whatsapp-float" aria-label="Hubungi WhatsApp Ekspor">
        <span class="whatsapp-icon-pulse">
            <svg width="22" height="22" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
        </span>
        <span>Chat WhatsApp Ekspor</span>
    </a>

    <!-- Back to Top -->
    <button class="back-to-top" id="backToTop" aria-label="Kembali ke atas">↑</button>

    <!-- Toast -->
    <div class="toast" id="toast" role="alert" aria-live="polite"></div>

    <script>
        // ============================================
        // NAVBAR SCROLL EFFECT
        // ============================================
        const navbar = document.getElementById('navbar');
        const backToTop = document.getElementById('backToTop');

        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
                backToTop.classList.add('visible');
            } else {
                navbar.classList.remove('scrolled');
                backToTop.classList.remove('visible');
            }
        });

        // ============================================
        // MOBILE NAV
        // ============================================
        const navToggle = document.getElementById('navToggle');
        const mobileNav = document.getElementById('mobileNav');
        const mobileNavClose = document.getElementById('mobileNavClose');

        function openMobileNav() {
            mobileNav.classList.add('open');
            navToggle.setAttribute('aria-expanded', 'true');
            document.body.style.overflow = 'hidden';
        }

        function closeMobileNav() {
            mobileNav.classList.remove('open');
            navToggle.setAttribute('aria-expanded', 'false');
            document.body.style.overflow = '';
        }

        navToggle.addEventListener('click', openMobileNav);
        mobileNavClose.addEventListener('click', closeMobileNav);

        // Close on link click
        mobileNav.querySelectorAll('.mobile-nav-link').forEach(link => {
            link.addEventListener('click', closeMobileNav);
        });

        // ============================================
        // BACK TO TOP
        // ============================================
        backToTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        // ============================================
        // SCROLL ANIMATION (AOS-like)
        // ============================================
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const delay = entry.target.dataset.delay || 0;
                    setTimeout(() => {
                        entry.target.classList.add('aos-animate');
                    }, parseInt(delay));
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        document.querySelectorAll('[data-aos]').forEach(el => {
            observer.observe(el);
        });

        // ============================================
        // COUNTER ANIMATION
        // ============================================
        function animateCounter(el, target, suffix = '') {
            const duration = 2000;
            const step = target / (duration / 16);
            let current = 0;
            const timer = setInterval(() => {
                current += step;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                el.textContent = Math.floor(current).toLocaleString('id-ID') + suffix;
            }, 16);
        }

        const counterObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const el = entry.target;
                    const target = parseInt(el.dataset.count);
                    const suffix = el.dataset.suffix || '';
                    animateCounter(el, target, suffix);
                    counterObserver.unobserve(el);
                }
            });
        }, { threshold: 0.5 });

        document.querySelectorAll('[data-count]').forEach(el => {
            counterObserver.observe(el);
        });

        // ============================================
        // TOAST NOTIFICATION
        // ============================================
        function showToast(message, icon = '✅') {
            const toast = document.getElementById('toast');
            toast.innerHTML = `${icon} ${message}`;
            toast.classList.add('show');
            setTimeout(() => toast.classList.remove('show'), 4000);
        }

        // Expose globally
        window.showToast = showToast;

        // ============================================
        // HERO PARTICLES
        // ============================================
        const particlesContainer = document.getElementById('heroParticles');
        if (particlesContainer) {
            for (let i = 0; i < 20; i++) {
                const particle = document.createElement('div');
                particle.className = 'hero-particle';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.width = (Math.random() * 3 + 1) + 'px';
                particle.style.height = particle.style.width;
                particle.style.animationDuration = (Math.random() * 8 + 6) + 's';
                particle.style.animationDelay = (Math.random() * 8) + 's';
                particlesContainer.appendChild(particle);
            }
        }
    </script>

    @stack('scripts')
</body>
</html>
