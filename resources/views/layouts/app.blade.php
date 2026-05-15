<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Cuci Mobil Motor') }}</title>
    @vite('resources/css/app.css')
    <style>
        :root {
            --body-bg: #f1f5f9;
            --card-bg: #ffffff;
            --card-ring: rgba(0,0,0,0.04);
            --nav-bg: rgba(255,255,255,0.8);
            --nav-border: rgba(255,255,255,0.2);
            --text-primary: #1e293b;
            --text-secondary: #334155;
            --text-tertiary: #475569;
            --text-muted: #64748b;
            --text-very-muted: #94a3b8;
            --border-subtle: #f1f5f9;
            --border-visible: #e2e8f0;
            --bg-subtle: #f8fafc;
            --bg-visible: #f1f5f9;
            --shadow: rgba(0,0,0,0.04);
            --shadow-md: rgba(0,0,0,0.06);
            --hover-bg: #f1f5f9;
            --hover-blue: #eff6ff;
            --hover-red: #fef2f2;
            --hover-emerald: #ecfdf5;
            --success-bg: #ecfdf5;
            --success-border: rgba(167,243,208,0.6);
            --success-text: #059669;
            --error-bg: #fef2f2;
            --error-border: rgba(254,202,202,0.6);
            --error-text: #dc2626;
            --accent-blue: #2563eb;
            --accent-indigo: #4f46e5;
            --accent-emerald: #059669;
            --accent-amber: #d97706;
        }
        body.dark {
            --body-bg: #080c1a;
            --card-bg: #111827;
            --card-ring: rgba(59,130,246,0.08);
            --nav-bg: rgba(8,12,26,0.92);
            --nav-border: rgba(51,65,85,0.4);
            --text-primary: #f1f5f9;
            --text-secondary: #e2e8f0;
            --text-tertiary: #cbd5e1;
            --text-muted: #94a3b8;
            --text-very-muted: #64748b;
            --border-subtle: #1e293b;
            --border-visible: #334155;
            --bg-subtle: #0f172a;
            --bg-visible: #1e293b;
            --shadow: rgba(0,0,0,0.4);
            --shadow-md: rgba(0,0,0,0.5);
            --hover-bg: #1e293b;
            --hover-blue: #172554;
            --hover-red: #450a0a;
            --hover-emerald: #064e3b;
            --success-bg: #064e3b;
            --success-border: rgba(52,211,153,0.15);
            --success-text: #6ee7b7;
            --error-bg: #450a0a;
            --error-border: rgba(248,113,113,0.15);
            --error-text: #fca5a5;
            --accent-blue: #3b82f6;
            --accent-indigo: #6366f1;
            --accent-emerald: #34d399;
            --accent-amber: #f59e0b;
        }
        body {
            background: var(--body-bg);
            transition: background .35s ease, color .35s ease;
        }
        body, .text-gray-800, .text-gray-700, .text-gray-600, .text-gray-500, .text-gray-400, .text-gray-300 {
            transition: color .35s ease, background .35s ease, border-color .35s ease, box-shadow .35s ease;
        }
        body.dark { color: var(--text-primary); }
        body.dark .text-gray-800 { color: var(--text-primary) !important; }
        body.dark .text-gray-700 { color: var(--text-secondary) !important; }
        body.dark .text-gray-600 { color: var(--text-tertiary) !important; }
        body.dark .text-gray-500 { color: var(--text-muted) !important; }
        body.dark .text-gray-400 { color: var(--text-very-muted) !important; }
        body.dark .text-gray-300 { color: #475569 !important; }
        body.dark .bg-white { background: var(--card-bg) !important; }
        body.dark .bg-gray-50 { background: var(--bg-subtle) !important; }
        body.dark .bg-gray-100 { background: var(--bg-visible) !important; }
        body.dark .border-gray-100 { border-color: var(--border-subtle) !important; }
        body.dark .border-gray-200 { border-color: var(--border-visible) !important; }
        body.dark .border-gray-300 { border-color: var(--border-visible) !important; }
        body.dark .shadow-sm { box-shadow: 0 1px 2px 0 var(--shadow) !important; }
        body.dark .shadow-md { box-shadow: 0 4px 6px -1px var(--shadow), 0 2px 4px -2px var(--shadow-md) !important; }
        body.dark .shadow-lg { box-shadow: 0 10px 15px -3px var(--shadow), 0 4px 6px -4px var(--shadow-md) !important; }
        body.dark .hover\:bg-gray-100:hover { background: var(--hover-bg) !important; }
        body.dark .hover\:bg-blue-50:hover { background: var(--hover-blue) !important; }
        body.dark .hover\:bg-red-50:hover { background: var(--hover-red) !important; }
        body.dark .hover\:bg-emerald-50:hover { background: var(--hover-emerald) !important; }
        body.dark .bg-emerald-50 { background: var(--success-bg) !important; }
        body.dark .border-emerald-200\/60 { border-color: var(--success-border) !important; }
        body.dark .text-emerald-700 { color: var(--success-text) !important; }
        body.dark .text-emerald-600 { color: var(--success-text) !important; }
        body.dark .bg-red-50 { background: var(--error-bg) !important; }
        body.dark .border-red-200\/60 { border-color: var(--error-border) !important; }
        body.dark .text-red-700 { color: var(--error-text) !important; }
        body.dark .text-red-600 { color: var(--error-text) !important; }
        body.dark .divide-gray-100 > * + * { border-color: var(--border-visible) !important; }
        body.dark nav { background: var(--nav-bg) !important; border-color: var(--nav-border) !important; backdrop-filter: blur(12px) !important; -webkit-backdrop-filter: blur(12px) !important; }
        body.dark .bg-gradient-to-br.from-slate-50.to-blue-50 { background: var(--body-bg) !important; }
        body.dark .bg-gradient-to-r.from-gray-50.to-blue-50\/30 { background: linear-gradient(to right, var(--bg-subtle), var(--hover-blue)) !important; }
        body.dark .bg-gradient-to-r.from-gray-50.to-blue-50\/50 { background: linear-gradient(to right, var(--bg-subtle), var(--hover-blue)) !important; }
        body.dark .bg-gradient-to-br.from-gray-50.to-blue-50\/50 { background: linear-gradient(to bottom right, var(--bg-subtle), var(--hover-blue)) !important; }
        body.dark .bg-gradient-to-br.from-gray-50.to-indigo-50\/50 { background: linear-gradient(to bottom right, var(--bg-subtle), rgba(23,37,84,0.6)) !important; }
        body.dark .bg-gradient-to-br.from-amber-50.to-orange-50 { background: linear-gradient(to bottom right, #1c130a, #1c140a) !important; border-color: rgba(217,119,6,0.25) !important; }
        body.dark .bg-gradient-to-br.from-blue-50.to-cyan-50 { background: linear-gradient(to bottom right, #0c1624, #0c1f22) !important; border-color: rgba(37,99,235,0.25) !important; }
        body.dark .bg-gradient-to-br.from-emerald-50.to-teal-50 { background: linear-gradient(to bottom right, #0c1f16, #0c1f22) !important; border-color: rgba(16,185,129,0.25) !important; }
        body.dark .text-amber-700 { color: var(--accent-amber) !important; }
        body.dark .text-blue-700 { color: var(--accent-blue) !important; }
        body.dark .text-emerald-700 { color: var(--accent-emerald) !important; }
        body.dark .bg-amber-100 { background: #1c130a !important; }
        body.dark .bg-blue-100 { background: #0c1624 !important; }
        body.dark .bg-emerald-100 { background: #0c1f16 !important; }
        body.dark .border-amber-200\/60 { border-color: rgba(217,119,6,0.25) !important; }
        body.dark .border-blue-200\/60 { border-color: rgba(37,99,235,0.25) !important; }
        body.dark .border-emerald-200\/60 { border-color: rgba(16,185,129,0.25) !important; }
        body.dark .text-transparent.bg-clip-text.bg-gradient-to-r.from-blue-600.to-indigo-600,
        body.dark .text-transparent.bg-clip-text.bg-gradient-to-r.from-blue-600.to-indigo-600 span { -webkit-text-fill-color: transparent; }
        body.dark .shadow-blue-200 { box-shadow: 0 4px 12px -2px rgba(59,130,246,0.25) !important; }
        body.dark .shadow-emerald-200 { box-shadow: 0 4px 12px -2px rgba(52,211,153,0.2) !important; }
        body.dark .shadow-amber-200 { box-shadow: 0 4px 12px -2px rgba(245,158,11,0.2) !important; }
        body.dark input:not([type="submit"]):not([type="button"]):not([type="checkbox"]):not([type="radio"]),
        body.dark select,
        body.dark textarea {
            background: #0f172a !important;
            border-color: #334155 !important;
            color: var(--text-primary) !important;
        }
        body.dark input:focus:not([type="submit"]):not([type="button"]),
        body.dark select:focus,
        body.dark textarea:focus {
            border-color: var(--accent-blue) !important;
            box-shadow: 0 0 0 3px rgba(59,130,246,0.15) !important;
        }
        body.dark .bg-blue-50 { background: var(--hover-blue) !important; }
        body.dark .text-blue-600 { color: var(--accent-blue) !important; }
        body.dark .hover\:text-blue-600:hover { color: var(--accent-blue) !important; }
        body.dark th { color: var(--text-muted) !important; }
        body.dark .bg-gradient-to-r.from-gray-50.to-blue-50\/50 th { color: var(--text-muted) !important; }

        .dark-toggle {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            transition: all .2s;
            background: transparent;
            color: var(--text-muted);
            position: relative;
        }
        .dark-toggle:hover {
            background: var(--hover-bg);
            color: var(--text-primary);
        }
        .dark-toggle svg { width: 18px; height: 18px; }
        .moon-icon { display: none; }
        body.dark .sun-icon { display: none; }
        body.dark .moon-icon { display: block; }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 to-blue-50 font-sans antialiased min-h-screen">
    <nav class="bg-white/80 backdrop-blur-lg border-b border-white/20 shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center space-x-8">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-2.5 text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600 font-bold text-lg">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        <span>Cuci Mobil & Motor</span>
                    </a>
                    @auth
                    <div class="hidden md:flex items-center space-x-1">
                        <a href="{{ route('orders.index') }}" class="px-3 py-2 rounded-lg text-sm font-medium text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition-all duration-200 {{ request()->routeIs('orders.*') ? 'text-blue-600 bg-blue-50' : '' }}">Antrian</a>
                        @if (Auth::user()->isAdmin())
                            <a href="{{ route('services.index') }}" class="px-3 py-2 rounded-lg text-sm font-medium text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition-all duration-200 {{ request()->routeIs('services.*') ? 'text-blue-600 bg-blue-50' : '' }}">Layanan</a>
                        @endif
                        <a href="{{ route('reports.index') }}" class="px-3 py-2 rounded-lg text-sm font-medium text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition-all duration-200 {{ request()->routeIs('reports.*') ? 'text-blue-600 bg-blue-50' : '' }}">Laporan</a>
                    </div>
                    @endauth
                </div>
                <div class="flex items-center space-x-2">
                    <button class="dark-toggle" onclick="toggleDark()" aria-label="Toggle dark mode">
                        <svg class="sun-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        <svg class="moon-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    </button>
                    @auth
                        <div class="hidden sm:flex items-center space-x-3">
                            <div class="flex items-center space-x-2 px-3 py-1.5 bg-gray-50 rounded-full">
                                <div class="w-6 h-6 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white text-xs font-bold">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                                <span class="text-sm font-medium text-gray-700">{{ Auth::user()->name }}</span>
                                @if (Auth::user()->isAdmin())
                                    <span class="px-2 py-0.5 text-xs font-semibold bg-gradient-to-r from-purple-500 to-pink-500 text-white rounded-full">Admin</span>
                                @endif
                            </div>
                        </div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="p-2 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-all duration-200" title="Keluar">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-blue-600 transition-all duration-200">Masuk</a>
                        <a href="{{ route('register') }}" class="px-4 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all duration-200 text-sm font-medium shadow-md shadow-blue-200 hover:shadow-lg hover:shadow-blue-300">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if (session('success'))
            <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200/60 text-emerald-700 rounded-2xl flex items-center space-x-3 shadow-sm" role="alert">
                <div class="w-8 h-8 bg-emerald-100 rounded-full flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <span class="text-sm font-medium">{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 p-4 bg-red-50 border border-red-200/60 text-red-700 rounded-2xl flex items-center space-x-3 shadow-sm" role="alert">
                <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <span class="text-sm font-medium">{{ session('error') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    <script>
        function toggleDark() {
            document.body.classList.toggle('dark');
            localStorage.setItem('theme', document.body.classList.contains('dark') ? 'dark' : 'light');
        }
        if (localStorage.getItem('theme') === 'dark') {
            document.body.classList.add('dark');
        }
    </script>
</body>
</html>
