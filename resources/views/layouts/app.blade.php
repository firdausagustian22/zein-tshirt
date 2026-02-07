    <!DOCTYPE html>
    <html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>@yield('title', 'Zein T-Shirt - Konveksi Kaos Sidoarjo')</title>
        <meta name="csrf-token" content="{{ csrf_token() }}">

        {{-- 1. Assets (Tailwind & Font) --}}
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script src="https://cdn.tailwindcss.com?plugins=forms,typography,aspect-ratio"></script>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
        
        <link rel="shortcut icon" type="image/png/jpg" href="images/LOGO ZEIN 1.png"/>

        
        {{-- Alpine.js (Wajib untuk Mobile Menu & Slider) --}}
        <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

        {{-- 2. Custom Styles --}}
        <style>
            :root { --primary: #BB3322; --primary-dark: #9E2B1C; --neutral-900: #171717; }
            body { font-family: 'Inter', sans-serif; overflow-x: hidden; }
            
        /* --- NAVBAR STYLES --- */
            .main-header {
                width: 100%;
                transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                z-index: 50;
            }

            /* 1. Navbar di Halaman HOME (Awal) -> Transparan di Bawah */
            .navbar-home-initial {
    position: absolute;
    top: 0;
    left: 0;
    background: transparent;
    backdrop-filter: none;
    -webkit-backdrop-filter: none;
    border-bottom: none;
}
            /* Sembunyikan Logo & Mobile Toggle saat di posisi awal (sesuai request) */
            .navbar-home-initial .logo-brand, 
            .navbar-home-initial .mobile-toggle-btn {
                opacity: 0; 
                pointer-events: none;
            }

            /* 2. Navbar Fixed (Scrolled / Halaman Lain) -> Putih di Atas */
            .navbar-fixed {
        position: fixed;
        top: 0;
        left: 0;
        background: rgba(255, 255, 255, 0.75); /* lebih ringan */
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        padding: 10px 0;
    }

            /* Munculkan kembali elemen */
            .navbar-fixed .logo-brand, 
            .navbar-fixed .mobile-toggle-btn {
                opacity: 1;
                pointer-events: auto;
            }

            @keyframes slideDown {
                from { transform: translateY(-100%); }
                to { transform: translateY(0); }
            }

            /* --- MENU LINKS --- */
            .nav-links a {
                position: relative;
                font-weight: 600;
                text-transform: uppercase;
                font-size: 13px;
                letter-spacing: 1px;
                transition: color 0.3s ease;
                padding-bottom: 5px;
            }

            /* Warna Teks Menu */
            .navbar-home-initial .nav-links a { color: #ffffff; }
            .navbar-fixed .nav-links a { color: #171717; }

            /* Hover & Active State (Garis Merah) */
            .nav-links a:hover,
            .nav-links a.active {
                color: var(--primary) !important;
            }
            .nav-links a::after {
                content: '';
                position: absolute;
                bottom: 0;
                left: 0;
                width: 0%;
                height: 2px;
                background: var(--primary);
                transition: width 0.3s ease;
            }
            .nav-links a:hover::after,
            .nav-links a.active::after {
                width: 100%;
            }

            /* --- MOBILE MENU --- */
            .mobile-menu-overlay {
                position: fixed;
                top: 0; left: 0; width: 100%; height: 100vh;
                background: rgba(0,0,0,0.5);
                z-index: 40;
                opacity: 0; visibility: hidden;
                transition: 0.3s;
            }
            .mobile-menu-drawer {
                position: fixed;
                top: 0; right: 0; width: 280px; height: 100vh;
                background: white;
                z-index: 50;
                transform: translateX(100%);
                transition: transform 0.3s ease-in-out;
                box-shadow: -5px 0 15px rgba(0,0,0,0.1);
                display: flex;
                flex-direction: column;
                padding: 2rem;
            }
            .mobile-menu-active .mobile-menu-overlay { opacity: 1; visibility: visible; }
            .mobile-menu-active .mobile-menu-drawer { transform: translateX(0); }

            .mobile-link {
                font-size: 16px;
                font-weight: 600;
                color: #333;
                padding: 12px 0;
                border-bottom: 1px solid #f3f4f6;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            .mobile-link.active { color: var(--primary); }

            nav,
.nav-links,
.nav-links li,
.nav-links a {
    background: transparent !important;
    backdrop-filter: none !important;
    box-shadow: none !important;
}

/* Fade-in menu */
/* Menu selalu terlihat */
.menu-fade {
    opacity: 1;
    transform: translateY(0);
    transition: opacity 0.6s ease, transform 0.6s ease;
}

/* Efek saat scroll */
.menu-fade.scrolled {
    opacity: 0;
    transform: translateY(-6px);
}

.menu-fade.show {
    opacity: 1;
    transform: translateY(0);
}

        </style>
        @stack('styles')
    </head>
        

    <body class="antialiased text-gray-700" x-data="{ mobileOpen: false }"> 
        
    @php
            $isHome = request()->routeIs('home');
            // Jika di Home, mulai dengan class 'navbar-home-initial'.
            // Jika halaman lain, langsung 'navbar-fixed'.
            $navClass = $isHome ? 'navbar-home-initial' : 'navbar-fixed';
        @endphp
            
            {{-- HEADER --}}
            @unless (request()->routeIs('admin.*') || request()->routeIs('bendahara.*'))
        <header class="main-header {{ $navClass }} flex items-center justify-between px-6 md:px-12 py-4">
                
                    {{-- Logo sebagai tombol login --}}
                @guest
                    <a href="{{ route('home') }}" class="flex items-center space-x-2 group">
                        <img src="{{ asset('images/LOGO ZEIN 1.png') }}" alt="Zein Logo" class="h-11 logo-hover">
                        <span class="sr-only">Login</span>
                    </a>
                @else
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-2 group">
                        <img src="{{ asset('images/LOGO ZEIN 1.png') }}" alt="Zein Logo" class="h-11 logo-hover">
                    </a>
                @endguest
                    

                    {{-- 2. DESKTOP MENU (Tengah/Kanan) --}}
            <nav class="hidden md:block menu-fade">
                <ul class="nav-links flex gap-8">
                    <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a></li>
                    <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">Tentang</a></li>
                    <li><a href="{{ route('catalog.index') }}" class="{{ request()->routeIs('catalog.*') ? 'active' : '' }}">Katalog</a></li>
                    <li><a href="{{ route('testimonials') }}" class="{{ request()->routeIs('testimonials') ? 'active' : '' }}">Testimoni</a></li>
                    <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Kontak</a></li>
                </ul>
            </nav>

            {{-- 3. MOBILE MENU TOGGLE (Kanan) --}}
            <button @click="mobileOpen = true" class="mobile-toggle-btn md:hidden text-2xl text-gray-800 transition-opacity duration-300">
                <i class="fas fa-bars"></i>
            </button>

        </header>

        {{-- MOBILE MENU DRAWER (Offcanvas) --}}
        <div :class="mobileOpen ? 'mobile-menu-active' : ''">
            <div class="mobile-menu-overlay" @click="mobileOpen = false"></div>
            <div class="mobile-menu-drawer">
                <div class="flex justify-between items-center mb-8">
                    <img src="{{ asset('images/LOGO ZEIN 1.png') }}" alt="Logo" class="h-8">
                    <button @click="mobileOpen = false" class="text-2xl text-gray-500"><i class="fas fa-times"></i></button>
                </div>
                <nav class="flex flex-col">
                    <a href="{{ route('home') }}" class="mobile-link {{ request()->routeIs('home') ? 'active' : '' }}">
                        Beranda <i class="fas fa-chevron-right text-xs"></i>
                    </a>
                    <a href="{{ route('about') }}" class="mobile-link {{ request()->routeIs('about') ? 'active' : '' }}">
                        Tentang <i class="fas fa-chevron-right text-xs"></i>
                    </a>
                    <a href="{{ route('catalog.index') }}" class="mobile-link {{ request()->routeIs('catalog.*') ? 'active' : '' }}">
                        Katalog <i class="fas fa-chevron-right text-xs"></i>
                    </a>
                    <a href="{{ route('testimonials') }}" class="mobile-link {{ request()->routeIs('testimonials') ? 'active' : '' }}">
                        Testimoni <i class="fas fa-chevron-right text-xs"></i>
                    </a>
                    <a href="{{ route('contact') }}" class="mobile-link {{ request()->routeIs('contact') ? 'active' : '' }}">
                        Kontak <i class="fas fa-chevron-right text-xs"></i>
                    </a>
                </nav>
            </div>
        </div>
        @endunless

        {{-- MAIN CONTENT --}}
        <div class="flex flex-col min-h-screen">
            @yield('hero')

            {{-- Padding top otomatis jika bukan Home (karena navbar fixed) --}}
            <main class="flex-grow {{ $isHome ? '' : 'pt-24' }}">
                @if(View::hasSection('hero'))
                    <div class="container mx-auto px-6 lg:px-8 pb-16">
                        @yield('content')
                    </div>
                @else
                    <div class="container mx-auto px-6 lg:px-8">
                        @yield('content')
                    </div>
                @endif
            </main>

            {{-- FOOTER (LENGKAP) --}}
            @unless (request()->routeIs('admin.*'))
            <footer class="bg-[#111] text-gray-400 py-16 border-t border-gray-800">
                <div class="container mx-auto px-6 lg:px-8">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                        {{-- Kolom 1: Brand --}}
                        <div>
                            <img src="{{ asset('images/LOGO ZEIN 1.png') }}" class="h-12 mb-6 opacity-80 brightness-0 invert" alt="Zein Logo">
                            <p class="text-sm leading-relaxed mb-6">
                                Konveksi kaos custom terpercaya di Sidoarjo. Kualitas distro, harga kompetitif, dan pelayanan ramah.
                            </p>
                            <div class="flex space-x-4">
                                <a href="#" class="text-white hover:text-primary"><i class="fab fa-instagram text-xl"></i></a>
                                <a href="#" class="text-white hover:text-primary"><i class="fab fa-tiktok text-xl"></i></a>
                                <a href="#" class="text-white hover:text-primary"><i class="fab fa-whatsapp text-xl"></i></a>
                            </div>
                        </div>

                        {{-- Kolom 2: Navigasi --}}
                        <div>
                            <h4 class="text-white font-bold mb-6 text-xs uppercase tracking-widest">Menu</h4>
                            <ul class="space-y-3 text-sm">
                                <li><a href="{{ route('home') }}" class="hover:text-primary transition-colors">Beranda</a></li>
                                <li><a href="{{ route('about') }}" class="hover:text-primary transition-colors">Tentang Kami</a></li>
                                <li><a href="{{ route('catalog.index') }}" class="hover:text-primary transition-colors">Katalog</a></li>
                                <li><a href="{{ route('contact') }}" class="hover:text-primary transition-colors">Kontak</a></li>
                            </ul>
                        </div>

                        {{-- Kolom 3: Layanan --}}
                        <div>
                            <h4 class="text-white font-bold mb-6 text-xs uppercase tracking-widest">Produk</h4>
                            <ul class="space-y-3 text-sm">
                                <li><a href="#" class="hover:text-primary transition-colors">Kaos Combed 30s</a></li>
                                <li><a href="#" class="hover:text-primary transition-colors">Kaos Polo</a></li>
                                <li><a href="#" class="hover:text-primary transition-colors">Sablon DTF</a></li>
                                <li><a href="#" class="hover:text-primary transition-colors">Seragam Komunitas</a></li>
                            </ul>
                        </div>

                        {{-- Kolom 4: Legal / Info --}}
                        <div>
                            <h4 class="text-white font-bold mb-6 text-xs uppercase tracking-widest">Workshop</h4>
                            <p class="text-sm leading-relaxed mb-4">
                                Jl. Ngampelsari RT.06/RW.02, Candi, Sidoarjo, Jawa Timur 61271
                            </p>
                            <ul class="space-y-3 text-sm">
                                <li><a href="#" class="hover:text-primary transition-colors">Syarat & Ketentuan</a></li>
                                <li><a href="#" class="hover:text-primary transition-colors">Kebijakan Privasi</a></li>
                            </ul>
                        </div>
                    </div>

                    {{-- Copyright --}}
                    <div class="text-center border-t border-gray-800 pt-8 text-xs text-gray-500 tracking-wider">
                        <p>&copy; {{ date('Y') }} ZEIN T-SHIRT. DESIGNED WITH <i class="fa fa-heart text-primary"></i> IN SIDOARJO.</p>
                    </div>
                </div>
            </footer>
            @endunless
        </div>

    
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            /* ===============================
       FADE-IN MENU SAAT SCROLL
    =============================== */
    const menu = document.querySelector('.menu-fade');

    function handleMenuFade() {
        if (!menu) return;

        if (window.scrollY > 20) {
            menu.classList.add('show');
            menu.classList.remove('scrolled');
        } else {
            menu.classList.remove('show');
            menu.classList.remove('scrolled');
        }
    }

    window.addEventListener('scroll', handleMenuFade);
    handleMenuFade();

            const header = document.querySelector('.main-header');
            
            // Cek apakah ini halaman Home (agar logika scroll hanya jalan di Home)
            // Kita gunakan class navbar-home-initial sebagai penanda
            const isHomePage = header.classList.contains('navbar-home-initial');

            if (isHomePage) {
                // Titik trigger: Saat scroll melewati tinggi layar dikurangi 100px
                const triggerPoint = window.innerHeight - 100; 

                function handleScroll() {
                    if (window.scrollY > triggerPoint) {
                        // Mode Scrolled (Fixed di Atas, Putih)
                        header.classList.remove('navbar-home-initial');
                        header.classList.add('navbar-fixed');
                    } else {
                        // Mode Awal (Absolute di Bawah, Transparan)
                        header.classList.add('navbar-home-initial');
                        header.classList.remove('navbar-fixed');
                    }
                }

                window.addEventListener('scroll', handleScroll);
                // Panggil sekali saat load
                handleScroll();
            }

            // --- BAGIAN INI JANGAN DIUBAH (GSAP Animations Lama Anda) ---
            if (typeof gsap !== 'undefined') {
                gsap.from('.logo-anim-target', { 
                    opacity: 0, 
                    x: -50, 
                    duration: 1, 
                    ease: 'power3.out', 
                    delay: 0.5 
                });
                
                gsap.from('.nav-links li', { 
                    opacity: 0, 
                    y: 20, 
                    duration: 0.8, 
                    stagger: 0.1, 
                    ease: 'power3.out', 
                    delay: 0.7 
                });
            }
        });
    </script>
    </body>
    </html>