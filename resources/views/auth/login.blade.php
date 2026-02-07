<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">

<title>Login - SIM Zein T-Shirt</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<script src="https://cdn.tailwindcss.com?plugins=forms"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"/>
<link rel="shortcut icon" type="image/png/jpg" href="images/LOGO ZEIN 1.png"/>
<style>
body{
    font-family:'Inter',sans-serif;
    min-height:100vh;
    background:
        linear-gradient(rgba(0,0,0,.35), rgba(0,0,0,.35)),
        url('{{ asset("images/bgbaju.jpg") }}');
    background-size:cover;
    background-position:center;
    background-repeat:no-repeat;
}

/* BLUR PANEL */
.blur-panel{
    background:rgba(255,255,255,.18);
    backdrop-filter:blur(35px);
    -webkit-backdrop-filter:blur(35px);
    border:1px solid rgba(255,255,255,.25);
    box-shadow:0 40px 90px rgba(0,0,0,.25);
}

/* GLASS INPUT */
.glass-input{
    background:rgba(255,255,255,.25);
    backdrop-filter:blur(12px);
    border:1px solid rgba(255,255,255,.35);
}
/* UNDERLINE ONLY INPUT */
.input-group {
    position: relative;
}

.input-group i {
    position: absolute;
    left: 0;
    bottom: 10px;
    font-size: 14px;
    color: rgba(0,0,0,.65);
}

.input-group input {
    width: 100%;
    background: transparent !important;
    border: none !important;
    border-bottom: 1.8px solid rgba(0,0,0,.45) !important;
    border-radius: 0 !important;
    padding: 8px 32px 6px 26px;
    font-size: 14px;
    color: #111;
    outline: none !important;
    box-shadow: none !important;
}

/* placeholder */
.input-group input::placeholder {
    color: rgba(0,0,0,.6);
}

/* focus effect */
.input-group input:focus {
    border-bottom-color: #BB3322 !important;
}

/* eye icon */
.toggle-eye {
    position: absolute;
    right: 0;
    bottom: 8px;
    cursor: pointer;
    color: rgba(0,0,0,.65);
}

/* FORCE REMOVE TAILWIND FORMS STYLE */
.input-group input {
    background-color: transparent !important;
    background: transparent !important;

    border: none !important;
    border-bottom: 1.8px solid rgba(0,0,0,.45) !important;

    border-radius: 0 !important;
    box-shadow: none !important;

    padding: 8px 32px 6px 26px;
    color: #111;
    outline: none !important;
}

/* HILANGKAN BACKGROUND SAAT AUTOFILL */
.input-group input:-webkit-autofill,
.input-group input:-webkit-autofill:hover,
.input-group input:-webkit-autofill:focus,
.input-group input:-webkit-autofill:active {
    -webkit-box-shadow: 0 0 0 1000px transparent inset !important;
    -webkit-text-fill-color: #111 !important;
    transition: background-color 9999s ease-in-out 0s;
}


</style>
</head>

<body class="flex items-center justify-center px-4">

<!-- MAIN CARD -->
<div class="relative w-full max-w-4xl rounded-3xl overflow-hidden grid grid-cols-1 md:grid-cols-2 blur-panel">

    <!-- LEFT PANEL -->
    <!-- LEFT PANEL -->
<div class="hidden md:flex flex-col justify-center items-center p-10 text-gray-900">

    <!-- LOGO -->
    <div class="mb-3">
        <img 
            src="{{ asset('images/LOGO ZEIN 1.png') }}"
            class="h-20 object-contain drop-shadow-lg"
        >
    </div>

    <!-- TAGLINE -->
    <p class="text-sm text-center opacity-80 leading-snug">
        Sistem Manajemen Produksi & Keuangan
    </p>

</div>


    <!-- RIGHT PANEL -->
    <div class="p-10 flex flex-col justify-center blur-panel">

        <h2 class="text-2xl font-semibold text-gray-900 mb-2">
            Members Log in
        </h2>
        <p class="text-sm text-gray-700 mb-8">
            Silakan masukkan detail akun Admin & Bendahara
        </p>

        @if ($errors->any())
            <div class="mb-4 text-sm text-red-700 bg-white/40 backdrop-blur p-3 rounded-lg">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
            @csrf

            <!-- EMAIL -->
            <div class="input-group">
    <i class="fas fa-envelope"></i>
    <input type="email" name="email" required placeholder="Email ID">
</div>


            <!-- PASSWORD -->
            <div class="input-group">
    <i class="fas fa-lock"></i>
    <input type="password" name="password" id="password" required placeholder="Password">
    <span class="toggle-eye" onclick="togglePassword()">
        <i id="eyeIcon" class="fas fa-eye"></i>
    </span>
</div>



            <div class="flex items-center text-xs text-gray-700">
                <input type="checkbox"
                    class="mr-2 rounded border-gray-400 text-[#BB3322] focus:ring-[#BB3322]">
                Remember Me?
            </div>

            <button type="submit"
                class="w-full bg-[#BB3322]/90 hover:bg-[#a12c1d] text-white py-3 rounded-full font-semibold shadow-lg transition">
                Log In
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="{{ route('home') }}" class="text-sm font-medium text-[#BB3322] hover:underline">
                BACK TO BERANDA
            </a>
        </div>

    </div>
</div>
<script>
function togglePassword() {
    const password = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');

    if (password.type === 'password') {
        password.type = 'text';
        eyeIcon.classList.remove('fa-eye');
        eyeIcon.classList.add('fa-eye-slash');
    } else {
        password.type = 'password';
        eyeIcon.classList.remove('fa-eye-slash');
        eyeIcon.classList.add('fa-eye');
    }
}
</script>

</body>
</html>
