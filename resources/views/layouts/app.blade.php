<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Inventory') - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    {{-- Global print styles: print only main content without header/chrome --}}
    <style>
        @media print {
            /* Hide body decoration and show only main content */
            body * {
                visibility: hidden;
            }

            /* Show main section */
            main, 
            main * {
                visibility: visible;
            }

            /* Specifically hide elements that shouldn't print even inside main */
            header,
            nav,
            button,
            input,
            .no-print,
            .tab-button,
            script,
            style {
                display: none !important;
                visibility: hidden !important;
            }

            /* Reset main content display */
            main {
                display: block !important;
                position: static !important;
                width: 100% !important;
                margin: 0 !important;
                padding: 20px !important;
                height: auto !important;
            }

            /* Make all main children visible and properly displayed */
            main > * {
                visibility: visible !important;
                display: block !important;
            }

            /* Show hidden tab content */
            .tab-content,
            .tab-content.hidden {
                display: block !important;
                visibility: visible !important;
            }

            /* Reset page styles */
            body, html {
                margin: 0;
                padding: 0;
                background: white;
                width: 100%;
            }

            /* Typography and content */
            h1, h2, h3, h4, h5, h6 {
                color: #000;
                page-break-after: avoid;
            }

            p, span, div, a {
                color: #000;
                visibility: visible;
            }

            /* Table styling */
            table {
                width: 100% !important;
                border-collapse: collapse !important;
                margin: 20px 0;
                visibility: visible;
            }

            thead {
                display: table-header-group;
                background-color: #f5f5f5;
            }

            tbody {
                display: table-row-group;
            }

            tr {
                page-break-inside: avoid;
                visibility: visible;
            }

            th, td {
                border: 1px solid #333;
                padding: 10px;
                text-align: left;
                background: white;
                color: #000;
                visibility: visible;
            }

            th {
                background-color: #f5f5f5;
                font-weight: bold;
            }

            /* Images */
            img {
                max-width: 100%;
                height: auto;
                visibility: visible;
            }

            /* Show all overflow content */
            .overflow-x-auto,
            .overflow-y-auto,
            .overflow-hidden {
                overflow: visible !important;
            }

            /* Remove all background colors except white */
            * {
                background-color: white !important;
                box-shadow: none !important;
            }

            /* Remove fixed positioning */
            .fixed,
            .sticky {
                position: static !important;
            }

            /* Grid and flex - show as normal */
            .grid,
            .flex {
                display: block !important;
            }

            /* Content spacing */
            .space-y-6 > * {
                margin-bottom: 20px;
            }
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex flex-col">
        <!-- Top Header & Navigation (fixed) -->
        <header class="fixed top-0 left-0 right-0 z-50 bg-gradient-to-r from-slate-900 via-purple-900 to-slate-900 text-white shadow-lg">
            <!-- Top Bar -->
            <div class="px-6 py-4 flex items-center justify-between border-b border-white/10">
                <div class="flex items-center space-x-3">
                    <div class="h-10 w-10 bg-gradient-to-br from-cyan-400 to-purple-500 rounded-lg flex items-center justify-center">
                        <i class="fas fa-boxes text-white font-bold"></i>
                    </div>
                    <h1 class="text-xl font-bold">Inventory System</h1>
                </div>

                <div class="flex items-center space-x-6">
                    <div class="text-right">
                        <p class="text-sm font-medium">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-300">{{ auth()->user()->getRoleLabel() }}</p>
                    </div>

                    <div class="relative">
                        <button id="user-menu-button" class="flex items-center space-x-2 hover:text-cyan-400 transition p-2 rounded-md focus:outline-none" aria-label="User menu" aria-expanded="false" aria-controls="user-dropdown">
                            <i class="fas fa-user-circle text-3xl"></i>
                            <i class="fas fa-chevron-down text-sm"></i>
                        </button>

                        <div id="user-dropdown" class="absolute right-0 mt-2 w-48 bg-slate-800 rounded-lg shadow-lg py-1 z-50 hidden border border-white/10">
                            <a href="#" class="block px-4 py-2 text-sm hover:bg-white/10 transition">
                                <i class="fas fa-user mr-2"></i>Profil
                            </a>
                            <a href="#" class="block px-4 py-2 text-sm hover:bg-white/10 transition">
                                <i class="fas fa-cog mr-2"></i>Pengaturan
                            </a>
                            <div class="border-t border-white/10 my-1"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm hover:bg-white/10 transition text-red-300">
                                    <i class="fas fa-sign-out-alt mr-2"></i>Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="px-6 py-3 overflow-x-auto">
                <div class="flex space-x-1 min-w-max">
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-cyan-500/20 text-cyan-300 border border-cyan-500/50' : 'text-gray-300 hover:bg-white/10' }} transition text-sm font-medium whitespace-nowrap">
                        <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                    </a>

                    @if(auth()->user()->isSuperAdmin() || auth()->user()->isAdminGudang())
                    <a href="{{ route('items.index') }}" class="px-4 py-2 rounded-lg {{ request()->routeIs('items.*') ? 'bg-cyan-500/20 text-cyan-300 border border-cyan-500/50' : 'text-gray-300 hover:bg-white/10' }} transition text-sm font-medium whitespace-nowrap">
                        <i class="fas fa-box mr-2"></i>Barang
                    </a>
                    @endif

                    <a href="{{ route('categories.index') }}" class="px-4 py-2 rounded-lg {{ request()->routeIs('categories.*') ? 'bg-cyan-500/20 text-cyan-300 border border-cyan-500/50' : 'text-gray-300 hover:bg-white/10' }} transition text-sm font-medium whitespace-nowrap">
                        <i class="fas fa-tags mr-2"></i>Kategori
                    </a>

                    @if(auth()->user()->isSuperAdmin() || auth()->user()->isAdminGudang())
                    <a href="{{ route('suppliers.index') }}" class="px-4 py-2 rounded-lg {{ request()->routeIs('suppliers.*') ? 'bg-cyan-500/20 text-cyan-300 border border-cyan-500/50' : 'text-gray-300 hover:bg-white/10' }} transition text-sm font-medium whitespace-nowrap">
                        <i class="fas fa-truck mr-2"></i>Supplier
                    </a>
                    @endif

                    @if(auth()->user()->isSuperAdmin() || auth()->user()->isAdminGudang())
                    <a href="{{ route('stock.in') }}" class="px-4 py-2 rounded-lg {{ request()->routeIs('stock.in') ? 'bg-cyan-500/20 text-cyan-300 border border-cyan-500/50' : 'text-gray-300 hover:bg-white/10' }} transition text-sm font-medium whitespace-nowrap">
                        <i class="fas fa-plus-circle mr-2 text-green-400"></i>Stok Masuk
                    </a>
                    <a href="{{ route('stock.out') }}" class="px-4 py-2 rounded-lg {{ request()->routeIs('stock.out') ? 'bg-cyan-500/20 text-cyan-300 border border-cyan-500/50' : 'text-gray-300 hover:bg-white/10' }} transition text-sm font-medium whitespace-nowrap">
                        <i class="fas fa-minus-circle mr-2 text-red-400"></i>Stok Keluar
                    </a>
                    <a href="{{ route('stock.history') }}" class="px-4 py-2 rounded-lg {{ request()->routeIs('stock.history') ? 'bg-cyan-500/20 text-cyan-300 border border-cyan-500/50' : 'text-gray-300 hover:bg-white/10' }} transition text-sm font-medium whitespace-nowrap">
                        <i class="fas fa-history mr-2"></i>Riwayat Stok
                    </a>
                    @endif

                    @if(auth()->user()->isSuperAdmin() || auth()->user()->isAdminGudang())
                    <a href="{{ route('barcode.index') }}" class="px-4 py-2 rounded-lg {{ request()->routeIs('barcode.*') ? 'bg-cyan-500/20 text-cyan-300 border border-cyan-500/50' : 'text-gray-300 hover:bg-white/10' }} transition text-sm font-medium whitespace-nowrap">
                        <i class="fas fa-qrcode mr-2"></i>Barcode
                    </a>
                    @endif

                    <a href="{{ route('reports.index') }}" class="px-4 py-2 rounded-lg {{ request()->routeIs('reports.*') ? 'bg-cyan-500/20 text-cyan-300 border border-cyan-500/50' : 'text-gray-300 hover:bg-white/10' }} transition text-sm font-medium whitespace-nowrap">
                        <i class="fas fa-chart-bar mr-2"></i>Laporan
                    </a>

                    @if(auth()->user()->isSuperAdmin())
                    <a href="{{ route('users.index') }}" class="px-4 py-2 rounded-lg {{ request()->routeIs('users.*') ? 'bg-cyan-500/20 text-cyan-300 border border-cyan-500/50' : 'text-gray-300 hover:bg-white/10' }} transition text-sm font-medium whitespace-nowrap">
                        <i class="fas fa-users mr-2"></i>User
                    </a>
                    <a href="{{ route('activity-logs.index') }}" class="px-4 py-2 rounded-lg {{ request()->routeIs('activity-logs.*') ? 'bg-cyan-500/20 text-cyan-300 border border-cyan-500/50' : 'text-gray-300 hover:bg-white/10' }} transition text-sm font-medium whitespace-nowrap">
                        <i class="fas fa-list mr-2"></i>Log Aktivitas
                    </a>
                    @endif
                </div>
            </nav>
        </header>

        <!-- Page Content -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6 pt-28">
            @yield('content')
        </main>
    </div>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const header = document.querySelector('header');
        const main = document.querySelector('main');

        // Adjust main padding to header height so content is never hidden
        function adjustMainPadding() {
            if (header && main) {
                main.style.paddingTop = header.offsetHeight + 'px';
            }
        }

        adjustMainPadding();
        window.addEventListener('resize', adjustMainPadding);

        const btn = document.getElementById('user-menu-button');
        const menu = document.getElementById('user-dropdown');
        if (!btn || !menu) return;

        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            const isHidden = menu.classList.contains('hidden');
            if (isHidden) {
                menu.classList.remove('hidden');
                menu.classList.add('block');
                btn.setAttribute('aria-expanded', 'true');
            } else {
                menu.classList.add('hidden');
                menu.classList.remove('block');
                btn.setAttribute('aria-expanded', 'false');
            }
        });

        // Close when clicking outside
        document.addEventListener('click', function(e) {
            if (!menu.classList.contains('hidden')) {
                if (!menu.contains(e.target) && !btn.contains(e.target)) {
                    menu.classList.add('hidden');
                    menu.classList.remove('block');
                    btn.setAttribute('aria-expanded', 'false');
                }
            }
        });

        // Close on Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !menu.classList.contains('hidden')) {
                menu.classList.add('hidden');
                menu.classList.remove('block');
                btn.setAttribute('aria-expanded', 'false');
            }
        });
    });
    </script>
</body>
</html>