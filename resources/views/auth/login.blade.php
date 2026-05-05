<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login - Cendana Resort</title>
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
<body class="bg-brand-dark text-slate-800 antialiased font-sans min-h-screen flex items-center justify-center relative overflow-hidden">
    
    <!-- Background Elements -->
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1542314831-c6a4d2747422?q=80&w=2070&auto=format&fit=crop" alt="Hotel Background" class="w-full h-full object-cover opacity-30">
        <div class="absolute inset-0 bg-gradient-to-t from-brand-dark via-brand-dark/80 to-transparent"></div>
    </div>

    <div class="relative z-10 w-full max-w-md px-6">
        <div class="text-center mb-8">
            <a href="{{ route('landing') }}" class="inline-block">
                <div class="w-16 h-16 bg-brand-light text-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg border-2 border-white/20">
                    <svg class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M4 10h3v7H4zM10 10h3v7h-3zM2 19h20v3H2zM14 10h3v7h-3zM12 2L2 7l1 2 9-5 9 5 1-2z"/>
                    </svg>
                </div>
            </a>
            <h1 class="text-3xl font-serif font-bold text-white tracking-wide">Cendana <span class="font-light">Admin</span></h1>
            <p class="text-brand-accent/70 mt-2 text-sm">Authorized Personnel Only</p>
        </div>

        <div class="glass-panel p-8 rounded-2xl shadow-2xl">
            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <!-- Username -->
                <div>
                    <label for="username" class="block text-sm font-medium text-slate-700 mb-1">Username</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path></svg>
                        </div>
                        <input id="username" type="text" name="username" value="{{ old('username') }}" required autofocus autocomplete="username" class="pl-10 w-full rounded-lg border-slate-300 shadow-sm px-4 py-3 focus:ring-brand-light focus:border-brand-light bg-white/50 focus:bg-white transition-colors" placeholder="admin">
                    </div>
                    <x-input-error :messages="$errors->get('username')" class="mt-2 text-red-500 text-sm" />
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </div>
                        <input id="password" type="password" name="password" required autocomplete="current-password" class="pl-10 w-full rounded-lg border-slate-300 shadow-sm px-4 py-3 focus:ring-brand-light focus:border-brand-light bg-white/50 focus:bg-white transition-colors" placeholder="••••••••">
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500 text-sm" />
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between">
                    <label for="remember_me" class="flex items-center cursor-pointer group">
                        <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-brand-light shadow-sm focus:ring-brand-light transition" name="remember">
                        <span class="ms-2 text-sm text-slate-600 group-hover:text-slate-900 transition">Remember me</span>
                    </label>
                </div>

                <div>
                    <button type="submit" class="w-full bg-brand-dark hover:bg-brand-light text-white font-semibold py-3 px-4 rounded-lg shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5">
                        Sign In to Dashboard
                    </button>
                </div>
                
                <div class="mt-6 text-center border-t border-slate-200/50 pt-6">
                    <p class="text-sm text-slate-600">
                        Belum punya akun? 
                        <a href="{{ route('register') }}" class="font-semibold text-brand-dark hover:text-brand-light transition-colors">Daftar di sini</a>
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
