<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @vite('resources/css/app.css')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Zein T-Shirt - Konveksi Kaos Sidoarjo')</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography,aspect-ratio"></script>

    <!-- Font & Icon -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --primary: #BB3322;
            --primary-dark: #9E2B1C;
            --primary-light: #D94835;
            --neutral-50: #FAFAFA;
            --neutral-100: #F5F5F5;
            --neutral-800: #262626;
            --neutral-900: #171717;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--neutral-50);
            scroll-behavior: smooth;
            color: #404040;
        }
        
        .bg-primary { background-color: var(--primary) !important; }
        .text-primary { color: var(--primary) !important; }
        .hover\:bg-primary-dark:hover { background-color: var(--primary-dark) !important; }
        .border-primary { border-color: var(--primary) !important; }

        /* Header minimalis dengan blur */
        .nav-blur {
            backdrop-filter: blur(20px) saturate(180%);
            background-color: rgba(255, 255, 255, 0.95);
            border-bottom: 1px solid rgba(187, 51, 34, 0.1);
        }

        header.nav-blur .nav-link {
            color: #404040 !important;
        }

        header.nav-blur .nav-link:hover,
        header.nav-blur .nav-link.active {
            color: var(--primary) !important;
        }

        header.nav-blur .mobile-toggle {
            color: var(--primary) !important;
        }

        /* Navigation clean style */
        nav a {
            position: relative;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-weight: 500;
            letter-spacing: -0.01em;
        }

        nav a.active::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
            width: 24px;
            height: 3px;
            background-color: currentColor;
            border-radius: 3px;
        }

        /* Button styles minimalis */
        .btn-outline {
            border: 1.5px solid currentColor;
            color: white;
            padding: 0.625rem 1.5rem;
            border-radius: 50px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-weight: 500;
            font-size: 0.9375rem;
            letter-spacing: -0.01em;
        }
        
        .btn-outline:hover {
            background: white;
            color: var(--primary);
            box-shadow: 0 4px 16px rgba(187, 51, 34, 0.15);
            transform: translateY(-1px);
        }

        /* Fade-in effect smooth */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.7s cubic-bezier(0.4, 0, 0.2, 1), 
                        transform 0.7s cubic-bezier(0.4, 0, 0.2, 1);
            will-change: opacity, transform;
        }
        
        .fade-in.show {
            opacity: 1;
            transform: translateY(0);
        }

        /* Mobile menu minimalis */
        .mobile-menu {
            background: white;
            border-top: 1px solid rgba(187, 51, 34, 0.1);
        }

        .mobile-menu a {
            color: #404040;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .mobile-menu a:hover {
            color: var(--primary);
            background-color: rgba(187, 51, 34, 0.05);
        }

        /* Footer minimalis */
        footer {
            background: linear-gradient(to bottom, var(--neutral-900), #0a0a0a);
        }

        footer a:hover {
            color: var(--primary-light) !important;
            transition: color 0.3s ease;
        }

        /* Social icons hover effect */
        .social-icon {
            width: 40px;
            height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            border: 1.5px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .social-icon:hover {
            border-color: var(--primary);
            background-color: rgba(187, 51, 34, 0.1);
            transform: translateY(-2px);
        }

        /* Smooth scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: var(--neutral-100);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-dark);
        }

        /* Logo hover effect */
        .logo-hover {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .logo-hover:hover {
            transform: scale(1.05);
            filter: drop-shadow(0 4px 8px rgba(187, 51, 34, 0.2));
        }
    </style>

    <!-- AlpineJS -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <!-- Fade-in Animation Script -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const fadeElements = document.querySelectorAll(".fade-in");
            const observerOptions = {
                threshold: 0.1,
                root: null,
                rootMargin: '0px 0px -50px 0px'
            };
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("show");
                    }
                });
            }, observerOptions);
            fadeElements.forEach(el => observer.observe(el));
        });
    </script>
</head>
<body class="text-gray-700 antialiased">
<div class="min-h-screen flex flex-col">

    {{-- HEADER --}}
    @unless (request()->routeIs('admin.*') || request()->routeIs('bendahara.*'))
    <header x-data="{ scrolled: false, mobileMenu: false }"
            x-init="window.addEventListener('scroll', () => scrolled = window.scrollY > 50)"
            :class="scrolled ? 'nav-blur' : 'bg-primary text-white'"
            class="fixed w-full top-0 z-50 transition-all duration-300">
        <div class="container mx-auto px-6 lg:px-8 flex justify-between items-center h-20">

            {{-- Logo sebagai tombol login --}}
            @guest
                <a href="{{ route('login') }}" class="flex items-center space-x-2 group">
                    <img src="{{ asset('images/LOGO ZEIN 1.png') }}" alt="Zein Logo" class="h-11 logo-hover">
                    <span class="sr-only">Login</span>
                </a>
            @else
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-2 group">
                    <img src="{{ asset('images/LOGO ZEIN 1.png') }}" alt="Zein Logo" class="h-11 logo-hover">
                </a>
            @endguest

            {{-- Desktop Nav --}}
            <nav class="hidden md:flex items-center space-x-10 text-sm">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }} relative">Beranda</a>
                <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }} relative">Tentang Kami</a>
                <a href="{{ route('catalog.index') }}" class="nav-link {{ request()->routeIs('catalog.*') ? 'active' : '' }} relative">Katalog</a>
                <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }} relative">Kontak</a>
            </nav>

            {{-- Mobile Button --}}
            <button class="md:hidden mobile-toggle" @click="mobileMenu = !mobileMenu">
                <i :class="mobileMenu ? 'fa fa-times' : 'fa fa-bars'" class="text-xl"></i>
            </button>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="mobileMenu" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 transform -translate-y-2"
             x-transition:enter-end="opacity-100 transform translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 transform translate-y-0"
             x-transition:leave-end="opacity-0 transform -translate-y-2"
             class="md:hidden mobile-menu">
            <div class="container mx-auto px-6 py-4 space-y-1">
                <a href="{{ route('home') }}" class="block py-3 px-4 rounded-lg">Beranda</a>
                <a href="{{ route('about') }}" class="block py-3 px-4 rounded-lg">Tentang Kami</a>
                <a href="{{ route('catalog.index') }}" class="block py-3 px-4 rounded-lg">Katalog</a>
                <a href="{{ route('contact') }}" class="block py-3 px-4 rounded-lg">Kontak</a>

                <div class="border-t border-gray-200 mt-4 pt-4">
                    @guest
                        <a href="{{ route('login') }}" class="flex items-center py-3 px-4 rounded-lg">
                            <i class="fa fa-sign-in-alt mr-3 text-primary"></i>Login
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="flex items-center py-3 px-4 rounded-lg">
                            <i class="fa fa-user-circle mr-3 text-primary"></i>Dashboard
                        </a>
                        <form action="{{ route('logout') }}" method="POST">@csrf
                            <button class="w-full flex items-center py-3 px-4 rounded-lg text-left">
                                <i class="fa fa-sign-out-alt mr-3 text-primary"></i>Logout
                            </button>
                        </form>
                    @endguest
                </div>
            </div>
        </div>
    </header>
    @endunless

    {{-- MAIN CONTENT --}}
    <main class="flex-grow pt-24 pb-16">
        <div class="container mx-auto px-6 lg:px-8">
            <section class="fade-in">
                @yield('content')
            </section>
        </div>
    </main>

    {{-- FOOTER --}}
    @unless (request()->routeIs('admin.*') || request()->routeIs('bendahara.*'))
    <footer class="text-gray-300 mt-20 py-16">
        <div class="container mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 fade-in">
                <div>
                    <img src="{{ asset('images/LOGO ZEIN 1.png') }}" class="h-11 mb-4 opacity-90">
                    <p class="text-sm text-gray-400 leading-relaxed mb-5">
                        Konveksi kaos custom terpercaya di Sidoarjo. Desain bebas, hasil maksimal.
                    </p>
                    <div class="flex space-x-3">
                        <a href="https://www.instagram.com/zeintshirt_sda" class="social-icon" aria-label="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://www.tiktok.com/@zeintshirt_sda" class="social-icon" aria-label="TikTok">
                            <i class="fab fa-tiktok"></i>
                        </a>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-white font-semibold mb-4 text-sm uppercase tracking-wide">Navigasi</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-white transition-colors">Tentang Kami</a></li>
                        <li><a href="{{ route('catalog.index') }}" class="hover:text-white transition-colors">Katalog</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white transition-colors">Kontak</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-white font-semibold mb-4 text-sm uppercase tracking-wide">Layanan</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="#" class="hover:text-white transition-colors">Kaos Combed 30s</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Kaos Polo</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Sablon DTF</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-white font-semibold mb-4 text-sm uppercase tracking-wide">Hubungi Kami</h4>
                    <ul class="space-y-3 text-sm">
                        <li class="flex items-start">
                            <i class="fa fa-map-marker-alt mr-3 text-primary mt-1"></i>
                            <span class="text-gray-400">Ngampelsari, Candi, Sidoarjo</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fab fa-whatsapp mr-3 text-primary"></i>
                            <a href="https://wa.me/6289523363610" class="hover:text-white transition-colors">0895-2336-3610</a>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="text-center border-t border-gray-800 mt-12 pt-8 text-sm text-gray-500">
                <p>&copy; {{ date('Y') }} Zein T-Shirt. Dibuat dengan <i class="fa fa-heart text-primary"></i> di Sidoarjo.</p>
            </div>
        </div>
    </footer>
    @endunless
</div>
</body>
</html>