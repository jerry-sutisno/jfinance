<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keuangan Mahasiswa</title>
    <!-- PWA Settings -->
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#F8FAFC">
    <link rel="apple-touch-icon" href="https://ui-avatars.com/api/?name=Keuangan&background=4F46E5&color=fff&size=192">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            500: '#6366f1',
                            600: '#4F46E5', // Primary Accent
                            700: '#4338ca',
                            900: '#1e293b', // Midnight Slate (Using Slate 800/900 tone)
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>

<body class="bg-[#F8FAFC] text-slate-800 antialiased selection:bg-brand-500 selection:text-white">

    <div class="flex h-[100dvh] overflow-hidden bg-[#F8FAFC]">

        <!-- Floating Sidebar -->
        <aside class="hidden md:flex flex-col w-72 m-6 mr-0 bg-brand-900 rounded-3xl shadow-xl overflow-hidden transition-all duration-300">
            <!-- Logo Section -->
            <div class="p-8 flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-brand-600 flex items-center justify-center shadow-lg shadow-brand-500/30">
                    <i class="fa-solid fa-wallet text-white text-lg"></i>
                </div>
                <span class="text-white text-xl font-bold tracking-tight">Je'sKeuangan</span>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-4 space-y-2 mt-4 overflow-y-auto">
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 px-4 py-3.5 rounded-2xl transition-all duration-300 ease-in-out {{ request()->routeIs('dashboard') ? 'bg-brand-600 text-white shadow-lg shadow-brand-500/20' : 'text-slate-400 hover:text-white hover:bg-slate-800/50 hover:translate-x-1' }}">
                    <i class="fa-solid fa-chart-pie w-5 text-center"></i>
                    <span class="font-medium">Dashboard</span>
                </a>

                <a href="{{ route('transaksi.index') }}" class="flex items-center space-x-3 px-4 py-3.5 rounded-2xl transition-all duration-300 ease-in-out {{ request()->routeIs('transaksi.*') ? 'bg-brand-600 text-white shadow-lg shadow-brand-500/20' : 'text-slate-400 hover:text-white hover:bg-slate-800/50 hover:translate-x-1' }}">
                    <i class="fa-solid fa-arrow-right-arrow-left w-5 text-center"></i>
                    <span class="font-medium">Transaksi</span>
                </a>

                <a href="{{ route('kategori') }}" class="flex items-center space-x-3 px-4 py-3.5 rounded-2xl transition-all duration-300 ease-in-out {{ request()->routeIs('kategori') ? 'bg-brand-600 text-white shadow-lg shadow-brand-500/20' : 'text-slate-400 hover:text-white hover:bg-slate-800/50 hover:translate-x-1' }}">
                    <i class="fa-solid fa-layer-group w-5 text-center"></i>
                    <span class="font-medium">Kategori</span>
                </a>
            </nav>

            <!-- Bottom User Profile -->
            <div class="p-4 mb-4">
                <div class="bg-slate-800/50 p-4 rounded-2xl flex items-center space-x-3 border border-slate-700/50 backdrop-blur-sm">
                    <div class="w-10 h-10 rounded-full bg-slate-700 flex items-center justify-center overflow-hidden border-2 border-brand-500/50">
                        <img src="https://ui-avatars.com/api/?name=Mahasiswa&background=4F46E5&color=fff" alt="User" class="w-full h-full object-cover">
                    </div>
                    <div>
                        <p class="text-sm font-medium text-white">Jerry Cmiww</p>
                        <p class="text-xs text-slate-400">Admin</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col h-full overflow-hidden relative">
            <!-- Top Navbar -->
            <header class="h-20 md:h-24 px-4 md:px-8 flex items-center justify-between">
                <div>
                    <h2 class="text-xl md:text-2xl font-bold text-slate-800">@yield('header', 'Dashboard')</h2>
                    <p class="hidden md:block text-sm text-slate-500 mt-1">@yield('subheader', 'Overview keuangan kamu hari ini')</p>
                </div>

                <div class="flex items-center space-x-5">
                    <!-- Notification Dropdown -->
                    <div class="relative">
                        <button id="notifButton" class="w-10 h-10 rounded-xl bg-white border border-slate-100 flex items-center justify-center text-slate-400 hover:text-brand-600 hover:shadow-lg hover:shadow-brand-500/5 transition-all duration-300 hover:-translate-y-0.5 relative">
                            <i class="fa-regular fa-bell text-lg"></i>
                            <span id="notifBadge" class="absolute top-2 right-2 w-2 h-2 bg-rose-500 rounded-full border-2 border-white transition-opacity duration-300"></span>
                        </button>

                        <!-- Dropdown Content -->
                        <div id="notifDropdown" class="hidden absolute right-0 mt-3 w-80 bg-white rounded-2xl shadow-xl border border-slate-100 overflow-hidden z-50 transform opacity-0 scale-95 transition-all duration-300 origin-top-right">
                            <div class="p-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                                <h3 class="font-bold text-slate-800">Notifikasi</h3>
                                <span id="notifCounter" class="text-xs font-medium text-brand-600 bg-brand-50 px-2 py-1 rounded-lg transition-opacity duration-300">2 Baru</span>
                            </div>
                            <div class="max-h-64 overflow-y-auto">
                                <a href="#" class="block p-4 hover:bg-slate-50 border-b border-slate-50 transition-colors">
                                    <p class="text-sm font-semibold text-slate-800">Pengeluaran Melebihi Batas</p>
                                    <p class="text-xs text-slate-500 mt-1">Kategori Hiburan bulan ini hampir melampaui budget.</p>
                                    <p class="text-[10px] text-slate-400 mt-2">2 jam yang lalu</p>
                                </a>
                                <a href="#" class="block p-4 hover:bg-slate-50 transition-colors">
                                    <p class="text-sm font-semibold text-slate-800">Pemasukan Berhasil Dicatat</p>
                                    <p class="text-xs text-slate-500 mt-1">Uang bulanan Rp 4.500.000 telah masuk.</p>
                                    <p class="text-[10px] text-slate-400 mt-2">1 hari yang lalu</p>
                                </a>
                            </div>
                            <div class="p-3 border-t border-slate-100 text-center">
                                <button id="markAllReadBtn" class="text-xs font-semibold text-brand-600 hover:text-brand-700 transition-colors w-full py-1">Tandai semua dibaca</button>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('transaksi.index') }}" class="flex items-center space-x-2 bg-white border border-slate-100 p-2 md:pl-3 md:pr-4 md:py-2 rounded-xl hover:shadow-lg hover:shadow-brand-500/5 transition-all duration-300 hover:-translate-y-0.5">
                        <i class="fa-solid fa-plus text-brand-600"></i>
                        <span class="hidden md:inline text-sm font-medium text-slate-700 ml-2">Catat Transaksi</span>
                    </a>

                    <!-- Profile Dropdown in Top Navbar -->
                    <div class="relative ml-2">
                        <button id="profileButton" class="flex items-center space-x-2 bg-white border border-slate-100 p-1 pr-3 rounded-xl hover:shadow-lg hover:shadow-brand-500/5 transition-all duration-300 hover:-translate-y-0.5">
                            <div class="w-8 h-8 rounded-lg bg-brand-100 flex items-center justify-center overflow-hidden">
                                <img src="https://ui-avatars.com/api/?name=Jerry+Cmiww&background=4F46E5&color=fff" alt="User" class="w-full h-full object-cover">
                            </div>
                            <i class="fa-solid fa-chevron-down text-xs text-slate-400"></i>
                        </button>

                        <!-- Dropdown Content -->
                        <div id="profileDropdown" class="hidden absolute right-0 mt-3 w-48 bg-white rounded-2xl shadow-xl border border-slate-100 overflow-hidden z-50 transform opacity-0 scale-95 transition-all duration-300 origin-top-right">
                            <div class="p-4 border-b border-slate-100 bg-slate-50/50">
                                <p class="text-sm font-bold text-slate-800">Jerry Cmiww</p>
                                <p class="text-xs text-slate-500">jerry@mahasiswa.com</p>
                            </div>
                            <div class="p-2">
                                <a href="{{ route('dashboard') }}" class="flex items-center space-x-2 p-2 rounded-xl hover:bg-slate-50 text-sm font-medium text-slate-600 hover:text-brand-600 transition-colors">
                                    <i class="fa-regular fa-user w-5 text-center"></i>
                                    <span>Profil Saya</span>
                                </a>
                                <a href="{{ route('dashboard') }}" class="flex items-center space-x-2 p-2 rounded-xl hover:bg-slate-50 text-sm font-medium text-slate-600 hover:text-brand-600 transition-colors">
                                    <i class="fa-solid fa-gear w-5 text-center"></i>
                                    <span>Pengaturan</span>
                                </a>
                            </div>
                            <div class="p-2 border-t border-slate-100">
                                <a href="{{ route('dashboard') }}" class="flex items-center space-x-2 p-2 rounded-xl hover:bg-rose-50 text-sm font-medium text-rose-600 transition-colors">
                                    <i class="fa-solid fa-arrow-right-from-bracket w-5 text-center"></i>
                                    <span>Keluar</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <div class="flex-1 overflow-x-hidden overflow-y-auto px-4 md:px-8 pb-24 md:pb-8 pt-2">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Mobile Bottom Navigation -->
    <nav class="md:hidden fixed bottom-0 w-full bg-white border-t border-slate-100 flex justify-around items-center h-16 z-50 pb-safe">
        <a href="{{ route('dashboard') }}" class="flex flex-col items-center justify-center w-full h-full space-y-1 {{ request()->routeIs('dashboard') ? 'text-brand-600' : 'text-slate-400' }}">
            <i class="fa-solid fa-chart-pie text-lg"></i>
            <span class="text-[10px] font-medium">Dashboard</span>
        </a>
        <a href="{{ route('transaksi.index') }}" class="flex flex-col items-center justify-center w-full h-full space-y-1 {{ request()->routeIs('transaksi.*') ? 'text-brand-600' : 'text-slate-400' }}">
            <i class="fa-solid fa-arrow-right-arrow-left text-lg"></i>
            <span class="text-[10px] font-medium">Transaksi</span>
        </a>
        <a href="{{ route('kategori') }}" class="flex flex-col items-center justify-center w-full h-full space-y-1 {{ request()->routeIs('kategori') ? 'text-brand-600' : 'text-slate-400' }}">
            <i class="fa-solid fa-layer-group text-lg"></i>
            <span class="text-[10px] font-medium">Kategori</span>
        </a>
    </nav>

    @stack('scripts')
    <script src="{{ asset('js/app.js') }}"></script>
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register("{{ asset('sw.js') }}")
                .then(registration => {
                    console.log('ServiceWorker registration successful with scope: ', registration.scope);
                }, err => {
                    console.log('ServiceWorker registration failed: ', err);
                });
            });
        }
    </script>
</body>

</html>