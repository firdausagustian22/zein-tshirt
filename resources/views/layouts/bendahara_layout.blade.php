<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Bendahara Dashboard') - SIM Zein T-Shirt</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <link rel="shortcut icon" type="image/png/jpg" href="images/LOGO ZEIN 1.png"/>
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
        [x-cloak] { display: none !important; }
        .bg-primary { background-color: var(--primary-color); }
        .hover\:bg-primary-dark:hover { background-color: var(--primary-dark); }

        .layout-container { display: flex; flex-direction: column; height: 100vh; }
        .sidebar {
            position: fixed; top: 0; left: 0; height: 100vh; z-index: 50;
            width: var(--sidebar-width); transition: transform 0.3s ease;
            background-color: var(--card-bg); border-right: 1px solid #E5E7EB;
            box-shadow: var(--shadow-soft); color: var(--text-light); padding: 1.5rem 1rem;
        }
        .sidebar.closed {
        width: 4.5rem;              /* sidebar kecil */
        }


        .sidebar .logo-text {
            color: var(--primary-color); font-weight: 800; font-size: 1.5rem;
            padding: 0.5rem 0; margin-bottom: 2rem; display: flex;
            align-items: center; justify-content: center;
        }

        .sidebar a { 
            color: var(--text-light); font-weight: 500; padding: 0.6rem 1rem;
            border-radius: var(--radius-md); display: flex; align-items: center;
            transition: 0.2s ease; font-size: 0.95rem;
        }
        .sidebar a:hover { background-color: #F3F4F6; color: var(--primary-color); }
        .sidebar a.active {
            background-color: var(--primary-color); color: white;
            font-weight: 600; box-shadow: var(--shadow-primary);
        }

        .submenu a { padding-left: 2.5rem; font-size: .9rem; }

        .admin-header {
            position: fixed; top: 0; right: 0; z-index: 40;
            left: var(--sidebar-width); transition: left 0.3s ease;
            height: var(--header-height); display: flex;
            align-items: center; justify-content: space-between;
            background-color: var(--card-bg); border-bottom: 1px solid #E5E7EB;
            box-shadow: 0 1px 3px rgba(0,0,0,.05); padding: 0 1.5rem;
        }
        .admin-header.sidebar-closed { left: 0 !important; }

        .main-content-wrapper {
            display: flex; flex: 1; overflow: hidden;
            padding-left: var(--sidebar-width); transition: .3s;
        }
        .main-content-wrapper.sidebar-closed { padding-left: 0 !important; }

        .main-content-wrapper main { 
            padding-top: calc(var(--header-height) + 1.5rem); width: 100%;
        }

        /* ===== RATAKAN & CENTER ICON SIDEBAR ===== */
.sidebar a i {
    width: 20px;          /* kunci lebar icon */
    text-align: center;   /* center icon */
    flex-shrink: 0;
}

/* Submenu: geser teks, bukan icon */
.submenu a {
    padding-left: 1rem;  /* ganti dari 2.5rem */
}

.submenu a i {
    margin-left: 0;
}

/* ================================
   SIDEBAR CLOSED (ICON ONLY)
================================ */

/* Link jadi center */
.sidebar.closed a {
    justify-content: center;
    padding: 0.75rem 0;
}

/* Sembunyikan teks menu (biarkan icon) */
.sidebar.closed a {
    font-size: 0;
}

/* Icon tetap tampil & center */
.sidebar.closed a i {
    font-size: 1.25rem;
    margin: 0;
    width: 24px;
}

/* Sembunyikan logo */
.sidebar.closed img {
    display: none;
}

/* Logout button jadi icon only */
.sidebar.closed button {
    font-size: 0;
    padding: 0.75rem 0;
}

.sidebar.closed button i {
    font-size: 1.25rem;
}

/* Header & konten menyesuaikan */
.admin-header.sidebar-closed {
    left: 4.5rem !important;
}

.main-content-wrapper.sidebar-closed {
    padding-left: 4.5rem !important;
}

    </style>
</head>

<body class="layout-container" x-data="{ sidebarOpen: true }">

    <aside class="sidebar flex flex-col justify-between" 
       :class="{ 'closed': !sidebarOpen }">

    <!-- ===== BAGIAN ATAS (LOGO + MENU) ===== -->
    <div>
        <!-- LOGO GAMBAR -->
        <div class="flex justify-center items-center py-6">
            <img src="{{ asset('images/LOGO ZEIN 1.png') }}"
                 alt="Zein Logo"
                 class="h-12 w-auto object-contain">
        </div>

        <nav class="space-y-1">

    <!-- DASHBOARD -->
    <a href="{{ route('bendahara.dashboard') }}" 
       class="{{ request()->routeIs('bendahara.dashboard') ? 'active' : '' }}">
        <i class="fas fa-tachometer-alt mr-3"></i> Dashboard
    </a>

    <!-- HARIAN -->
    <a href="{{ route('bendahara.harian') }}"
       class="{{ request()->routeIs('bendahara.harian') ? 'active' : '' }}">
        <i class="fas fa-calendar-day mr-3"></i> Harian
    </a>

    <!-- BULANAN -->
    <a href="{{ route('bendahara.bulanan') }}"
       class="{{ request()->routeIs('bendahara.bulanan') ? 'active' : '' }}">
        <i class="fas fa-calendar-alt mr-3"></i> Bulanan
    </a>

    <!-- TAHUNAN -->
    <a href="{{ route('bendahara.laporan.tahunan') }}"
       class="{{ request()->routeIs('bendahara.laporan.tahunan') ? 'active' : '' }}">
        <i class="fas fa-calendar mr-3"></i> Tahunan
    </a>

    <!-- PIUTANG -->
    <a href="{{ route('bendahara.piutang') }}"
       class="{{ request()->routeIs('bendahara.piutang') ? 'active' : '' }}">
        <i class="fas fa-hand-holding-usd mr-3"></i> Piutang
    </a>

</nav>



    </div>

    <!-- ===== BAGIAN BAWAH (LOGOUT) ===== -->
    <div class="px-4 pb-6">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="w-full bg-primary text-white py-2 px-4 rounded-md hover:bg-primary-dark">
                <i class="fas fa-sign-out-alt mr-2"></i> Logout
            </button>
        </form>
    </div>

</aside>


    <div class="main-content-wrapper" :class="{ 'sidebar-closed': !sidebarOpen }">
        
        <header class="admin-header" :class="{ 'sidebar-closed': !sidebarOpen }">
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = !sidebarOpen" class="hover:text-primary">
                    <i class="fas fa-bars fa-lg" x-show="sidebarOpen"></i>
                    <i class="fas fa-arrow-right-to-bracket fa-lg" x-show="!sidebarOpen" x-cloak></i>
                </button>
                <h1 class="text-gray-800">@yield('header-title', 'Dashboard Bendahara')</h1>
            </div>

            <div class="text-sm text-gray-600">
                Selamat Datang, 
                <span class="text-primary font-semibold">{{ Auth::user()->name }}</span>
            </div>
        </header>

        <main class="overflow-y-auto p-6">
            @yield('content')
        </main>

    </div>
@stack('scripts')

</body>
</html>
