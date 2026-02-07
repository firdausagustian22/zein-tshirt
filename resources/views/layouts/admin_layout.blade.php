<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Dashboard') - SIM Zein T-Shirt</title>

    <link rel="shortcut icon" type="image/png/jpg" href="images/LOGO ZEIN 1.png"/>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js untuk Toggle Sidebar dan Dropdown -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    
    @stack('styles')

    <style>
    :root {
        --primary-color: #BB3322;
        --primary-light: #D54636;
        --primary-dark: #9E2B1C;
        --sidebar-width: 14rem; 
        --header-height: 5rem; 
        --background-color: #F4F7F9;
        --card-bg: #FFFFFF;
        --text-dark: #1F2937;
        --text-light: #6B7280;
        --radius-md: 0.5rem;
        --shadow-soft: 0 4px 12px rgba(0, 0, 0, 0.05);
        --shadow-primary: 0 4px 8px rgba(187, 51, 34, 0.35);
    }

    body { font-family: 'Inter', sans-serif; background-color: var(--background-color); color: var(--text-dark); }
    .text-primary { color: var(--primary-color); }

    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

    [x-cloak] { display: none !important; }

    .bg-primary { background-color: var(--primary-color); }
    .hover\:bg-primary-dark:hover { background-color: var(--primary-dark); }

    /* Sidebar */
    .sidebar {
        position: fixed; top: 0; left: 0; height: 100vh; z-index: 50;
        width: var(--sidebar-width); transition: 0.3s ease;
        background-color: var(--card-bg); border-right: 1px solid #E5E7EB;
        padding: 1.5rem 1rem; box-shadow: var(--shadow-soft);
        color: var(--text-light);
    }

    .sidebar.closed {
        width: 4rem !important;
        overflow: hidden;
        padding-left: 0.7rem;
        padding-right: 0.7rem;
    }

    /* Hilangkan teks ketika closed */
    .sidebar.closed .menu-text {
        display: none !important;
    }

    /* Menu */
    .sidebar a {
        display: flex; align-items: center;
        color: var(--text-light);
        padding: 0.6rem 1rem;
        font-weight: 500;
        border-radius: var(--radius-md);
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .sidebar a:hover {
        background-color: #F3F4F6;
        color: var(--primary-color);
    }

    /* Active tetap muncul walau sidebar collapse */
    .sidebar a.active {
        background-color: var(--primary-color) !important;
        color: white !important;
        box-shadow: var(--shadow-primary);
        font-weight: 600;
    }

    /* Submenu */
    .submenu a {
        padding-left: 2.5rem;
        font-size: 0.9rem;
    }

    .submenu a.active {
        background-color: #F3F4F6 !important;
        color: var(--primary-color) !important;
        box-shadow: none;
        font-weight: 600;
    }

    .admin-header {
        position: fixed; top: 0; right: 0; z-index: 40;
        left: var(--sidebar-width); transition: left 0.3s ease;
        height: var(--header-height); align-items: center;
        background-color: var(--card-bg); border-bottom: 1px solid #E5E7EB;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        padding: 0 1.5rem;
    }

    .admin-header.sidebar-closed { left: 4rem !important; }

    .main-content-wrapper {
        display: flex; flex: 1; overflow: hidden;
        padding-left: var(--sidebar-width);
        transition: padding-left 0.3s ease;
    }

    .main-content-wrapper.sidebar-closed {
        padding-left: 4rem !important;
    }

    .main-content-wrapper main {
        padding-top: calc(var(--header-height) + 1.5rem);
    }

    .shadow-soft {
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

.custom-table th {
    font-size: 0.75rem;
    letter-spacing: 0.05em;
    font-weight: 600;
}

.custom-table td {
    border-bottom: 1px solid #F3F4F6;
}
</style>

</head>
<body class="layout-container" x-data="{ sidebarOpen: true }">

    <!-- SIDEBAR (Modern White) -->
    <aside class="text-gray-700 flex-shrink-0 flex flex-col justify-between p-4 overflow-y-auto no-scrollbar sidebar"
       :class="{ 'closed': !sidebarOpen }">

    <div>
        <div class="mb-4 mt-2 flex items-center">

    <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3">
        
        <!-- Logo Gambar -->
        <img src="{{ asset('images/LOGO ZEIN 1.png') }}" 
             alt="Logo"
             class="h-12 w-auto object-contain rounded">

    </a>

</div>


        <nav class="space-y-1">

            <!-- Dashboard -->
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center px-4 py-3 text-sm font-medium 
               {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt mr-3 fa-fw"></i>
                <span class="menu-text">Dashboard</span>
            </a>

            <!-- Data Master -->
            <div x-data="{ open: {{ request()->routeIs('admin.pelanggan.*') || request()->routeIs('master.*') ? 'true' : 'false' }} }">

                <a @click="open = !open" href="#"
                   class="flex items-center justify-between px-4 py-3 text-sm font-medium cursor-pointer
                   {{ request()->routeIs('admin.pelanggan.*') || request()->routeIs('master.*') ? 'active' : '' }}">

                    <span class="flex items-center">
                        <i class="fas fa-database mr-3 fa-fw"></i>
                        <span class="menu-text">Data Master</span>
                    </span>

                    <i class="fas" :class="{ 'fa-chevron-down': !open, 'fa-chevron-up': open }"></i>
                </a>

                <div x-show="open" class="submenu space-y-1 ml-2" x-cloak>

                    <a href="{{ route('admin.pelanggan.index') }}"
                       class="flex items-center py-2 text-sm {{ request()->routeIs('admin.pelanggan.*') ? 'active' : '' }}">
                        <span class="menu-text">Data Pelanggan</span>
                    </a>

                    <a href="{{ route('admin.master.warna.index') }}"
                       class="flex items-center py-2 text-sm {{ request()->routeIs('master.warna.*') ? 'active' : '' }}">
                        <span class="menu-text">Data Warna</span>
                    </a>

                    <a href="{{ route('admin.master.ukuran.index') }}"
                       class="flex items-center py-2 text-sm {{ request()->routeIs('master.ukuran.*') ? 'active' : '' }}">
                        <span class="menu-text">Data Ukuran</span>
                    </a>

                    <a href="{{ route('admin.master.produk.index') }}"
                       class="flex items-center py-2 text-sm {{ request()->routeIs('master.produk.*') ? 'active' : '' }}">
                        <span class="menu-text">Data Produk</span>
                    </a>
                </div>
            </div>

            <!-- Invoice Offline -->
            <a href="{{ route('invoice.index') }}"
               class="flex items-center px-4 py-3 text-sm font-medium {{ request()->routeIs('invoice.index') ? 'active' : '' }}">
                <i class="fas fa-file-alt mr-3 fa-fw"></i>
                <span class="menu-text">Invoice Offline</span>
            </a>

            <!-- Invoice Online -->
            <a href="{{ route('invoiceOnline.index') }}"
               class="flex items-center px-4 py-3 text-sm font-medium {{ request()->routeIs('invoiceOnline.index') ? 'active' : '' }}">
                <i class="fas fa-file-alt mr-3 fa-fw"></i>
                <span class="menu-text">Invoice Online</span>
            </a>

            <!-- Stok Baju -->
            <a href="{{ route('admin.master.stok.index') }}"
               class="flex items-center px-4 py-3 text-sm font-medium 
               {{ request()->routeIs('admin.master.stok.*') ? 'active' : '' }}">
                <i class="fas fa-shirt mr-3"></i>
                <span class="menu-text">Stok Baju</span>
            </a>

            <!-- Stok Kain -->
            <a href="{{ route('admin.master.stok-kain.index') }}"
   class="flex items-center px-4 py-3 text-sm font-medium 
   {{ request()->routeIs('admin.master.stok-kain.*') ? 'active' : '' }}">
    <i class="fas fa-ribbon mr-3"></i>
    <span class="menu-text">Stok Kain</span>
</a>


            <!-- Manajemen Konten -->
            <div x-data="{ open: {{ request()->is('admin/content*') ? 'true' : 'false' }} }">
                <button @click="open = !open" 
                        class="w-full flex items-center justify-between px-4 py-3 text-sm font-medium transition-colors duration-150 
                        {{ request()->is('admin/content*') ? 'text-gray-800 bg-gray-100' : 'text-gray-600 hover:text-gray-800 hover:bg-gray-50' }}">
                    <span class="inline-flex items-center">
                        <i class="fas fa-newspaper mr-3 fa-fw"></i>
                        <span class="menu-text">Manajemen Konten</span>
                    </span>
                    <i class="fas transition-transform duration-200" :class="{ 'fa-chevron-down': !open, 'fa-chevron-up': open }"></i>
                </button>

                <div x-show="open" x-cloak class="space-y-1 bg-gray-50 pt-1 pb-2">
                    
                    {{-- 1. Beranda (Slides) --}}
                 {{-- 1. Beranda (Slides) --}}
<a href="{{ route('admin.content.slides') }}" 
   class="flex items-center pl-11 py-2 text-sm text-gray-600 hover:text-primary-color hover:bg-gray-100 {{ request()->routeIs('admin.content.slides') ? 'text-primary-color font-bold' : '' }}">
    Beranda (Slides)
</a>

                    {{-- stats counter --}}

                <a href="{{ route('admin.content.stats') }}" 
                class="flex items-center px-4 py-2 mt-2 text-gray-600 transition-colors duration-200 transform rounded-md hover:bg-gray-200 hover:text-gray-700 {{ request()->routeIs('admin.content.stats') ? 'bg-gray-200 text-gray-700 font-bold' : '' }}">
                        Statistik / Counter
                    </a>

                    {{-- 2. Tentang Kami --}}
                    <a href="{{ route('admin.content.about') }}"
                       class="flex items-center pl-11 py-2 text-sm text-gray-600 hover:text-primary-color hover:bg-gray-100
                       {{ request()->routeIs('admin.content.about') ? 'text-primary-color font-bold' : '' }}">
                        Tentang Kami
                    </a>

                    {{-- 3. Katalog (Preview) --}}
                    <a href="{{ route('admin.content.catalog') }}"
                       class="flex items-center pl-11 py-2 text-sm text-gray-600 hover:text-primary-color hover:bg-gray-100
                       {{ request()->routeIs('admin.content.catalog') ? 'text-primary-color font-bold' : '' }}">
                        Katalog (Preview)
                    </a>

                    {{-- 4. Testimoni --}}
                    <a href="{{ route('admin.content.testimonials') }}"
                       class="flex items-center pl-11 py-2 text-sm text-gray-600 hover:text-primary-color hover:bg-gray-100
                       {{ request()->routeIs('admin.content.testimonials') ? 'text-primary-color font-bold' : '' }}">
                        Testimoni
                    </a>

                    {{-- 5. Kontak --}}
                    <a href="{{ route('admin.content.contact') }}"
                       class="flex items-center pl-11 py-2 text-sm text-gray-600 hover:text-primary-color hover:bg-gray-100
                       {{ request()->routeIs('admin.content.contact') ? 'text-primary-color font-bold' : '' }}">
                        Kontak
                    </a>
                </div>
            </div>

            <!-- Manage User -->
            <a href="{{ route('admin.user.index') }}"
               class="flex items-center px-4 py-3 text-sm font-medium 
               {{ request()->routeIs('admin.user.*') ? 'active' : '' }}">
                <i class="fas fa-user-cog mr-3 fa-fw"></i>
                <span class="menu-text">Manage User</span>
            </a>

        </nav>
    </div>

    <!-- Logout -->
    <div class="mt-6 px-4">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full bg-primary text-white py-2 px-4 rounded-md hover:bg-primary-dark">
                <i class="fas fa-sign-out-alt mr-2"></i>
                <span class="menu-text">Logout</span>
            </button>
        </form>
    </div>

</aside>


    <!-- Main Content & Header Wrapper -->
    <div class="main-content-wrapper" :class="{ 'sidebar-closed': !sidebarOpen }">
        
        <!-- HEADER (Fixed & Clean) -->
        <header class="flex items-center justify-between px-6 flex-shrink-0 admin-header"
                :class="{ 'sidebar-closed': !sidebarOpen }">
            
            <div class="flex items-center">
                <!-- TOMBOL TOGGLE -->
                <button @click="sidebarOpen = !sidebarOpen" 
                        class="text-gray-600 hover:text-primary mr-4 p-2 rounded-md transition"
                        title="Toggle Sidebar">
                    <i class="fas fa-bars fa-lg" x-show="sidebarOpen"></i>
                    <i class="fas fa-arrow-right-to-bracket fa-lg" x-show="!sidebarOpen" x-cloak></i>
                </button>
                <h1 class="text-gray-800">@yield('header-title', 'Dashboard Admin')</h1> 
            </div>

            <!-- User Info -->
            <div class="text-sm text-gray-600">
                Selamat Datang, <span class="font-medium text-primary">{{ Auth::user()->name ?? 'Admin' }}</span>
            </div>
        </header>

        <!-- Content Area -->
        <main class="flex-1 overflow-y-auto p-6 w-full"> 
            @yield('content')
        </main>
    </div>
    @stack('scripts')
</body>
</html>
