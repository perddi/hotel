<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - Cendana Resort</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600|playfair-display:400,500,600,700,800&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    },
                    colors: {
                        'brand-dark': '#1e3d34',
                        'brand-light': '#458c7a',
                        'brand-accent': '#eef6f4',
                        'brand-gold': '#d4af37',
                    }
                }
            }
        }
    </script>
    <style>
        .glass-panel {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
    </style>
</head>
<body class="bg-brand-dark text-slate-800 antialiased font-sans min-h-screen flex items-center justify-center relative overflow-hidden py-10">
    
    <!-- Background Elements -->
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1542314831-c6a4d2747422?q=80&w=2070&auto=format&fit=crop" alt="Hotel Background" class="w-full h-full object-cover opacity-30">
        <div class="absolute inset-0 bg-gradient-to-t from-brand-dark via-brand-dark/80 to-transparent"></div>
    </div>

    <div class="relative z-10 w-full max-w-lg px-6">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-serif font-bold text-white tracking-wide">Cendana <span class="font-light">Resort</span></h1>
            <p class="text-brand-accent/70 mt-2 text-sm">Buat akun Anda untuk mulai memesan</p>
        </div>

        <div class="glass-panel p-8 rounded-2xl shadow-2xl">
            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" class="w-full rounded-lg border-slate-300 shadow-sm px-4 py-3 focus:ring-brand-light focus:border-brand-light bg-white/50 focus:bg-white transition-colors" placeholder="Masukkan nama lengkap">
                    <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-500 text-sm" />
                </div>

                <!-- Username -->
                <div>
                    <label for="username" class="block text-sm font-medium text-slate-700 mb-1">Username</label>
                    <input id="username" type="text" name="username" value="{{ old('username') }}" required autocomplete="username" class="w-full rounded-lg border-slate-300 shadow-sm px-4 py-3 focus:ring-brand-light focus:border-brand-light bg-white/50 focus:bg-white transition-colors" placeholder="Pilih username unik">
                    <x-input-error :messages="$errors->get('username')" class="mt-2 text-red-500 text-sm" />
                </div>

                <!-- Email Address -->
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Alamat Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" class="w-full rounded-lg border-slate-300 shadow-sm px-4 py-3 focus:ring-brand-light focus:border-brand-light bg-white/50 focus:bg-white transition-colors" placeholder="email@contoh.com">
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500 text-sm" />
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password" class="w-full rounded-lg border-slate-300 shadow-sm px-4 py-3 focus:ring-brand-light focus:border-brand-light bg-white/50 focus:bg-white transition-colors" placeholder="Minimal 8 karakter">
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500 text-sm" />
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="w-full rounded-lg border-slate-300 shadow-sm px-4 py-3 focus:ring-brand-light focus:border-brand-light bg-white/50 focus:bg-white transition-colors" placeholder="Ulangi password di atas">
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-500 text-sm" />
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-brand-dark hover:bg-brand-light text-white font-semibold py-3 px-4 rounded-lg shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5">
                        Daftar Sekarang
                    </button>
                </div>
                
                <div class="mt-6 text-center border-t border-slate-200/50 pt-6">
                    <p class="text-sm text-slate-600">
                        Sudah punya akun? 
                        <a href="{{ route('login') }}" class="font-semibold text-brand-dark hover:text-brand-light transition-colors">Login di sini</a>
                    </p>
                </div>
            </form>
        </div>
        
        <p class="text-center text-xs text-white/50 mt-8">
            &copy; {{ date('Y') }} Cendana Resort. All rights reserved.
        </p>
    </div>
</body>
</html>
