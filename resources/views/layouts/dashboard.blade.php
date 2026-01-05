<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Simkas - Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <!-- Font Awesome Primary CDN -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Font Awesome Backup CDN -->
    <link href="https://use.fontawesome.com/releases/v6.4.0/css/all.css" rel="stylesheet" onerror="this.onerror=null;this.href='https://pro.fontawesome.com/releases/v6.4.0/css/all.css';">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <link rel="dns-prefetch" href="https://cdnjs.cloudflare.com">
    <style>
        /* Font Awesome fallback */
        .fas, .far, .fab, .fal, .fa {
            font-family: "Font Awesome 6 Free", "Font Awesome 6 Pro", "Font Awesome 6 Brands" !important;
            font-weight: 900;
        }
        
        /* Ensure icons are visible */
        i[class*="fa-"] {
            display: inline-block;
            font-style: normal;
            font-variant: normal;
            text-rendering: auto;
            line-height: 1;
        }
        
        /* Smooth scrolling */
        html {
            scroll-behavior: smooth;
        }

        /* Gradient text support */
        .bg-clip-text {
            -webkit-background-clip: text;
            background-clip: text;
        }

        /* Custom shadows */
        .shadow-3xl {
            box-shadow: 0 35px 60px -12px rgba(0, 0, 0, 0.25);
        }

        /* Backdrop blur support */
        .backdrop-blur-sm {
            backdrop-filter: blur(4px);
        }

        /* Custom animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.8s ease-out forwards;
        }

        /* Hover effects */
        .group:hover .group-hover\:animate-bounce {
            animation: bounce 1s infinite;
        }

        .group:hover .group-hover\:animate-pulse {
            animation: pulse 2s infinite;
        }

        .group:hover .group-hover\:animate-spin {
            animation: spin 1s linear infinite;
        }

        /* Sidebar animation */
        .sidebar-transition {
            transition: all 0.3s ease-in-out;
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div id="sidebar" class="bg-gradient-to-b from-purple-600 via-blue-600 to-indigo-700 text-white w-64 sidebar-transition transform -translate-x-full lg:translate-x-0 fixed lg:static inset-y-0 z-50">
            <div class="p-6">
                <!-- Logo -->
                <div class="flex items-center mb-8">
                    <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-church text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold">Simkas</h1>
                        <p class="text-blue-200 text-sm">Sistem Keuangan Gereja</p>
                    </div>
                </div>

                <!-- Navigation Menu -->
                <nav class="space-y-2">
                    <!-- Dashboard -->
                    <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-white/20 transition duration-300 {{ request()->routeIs('dashboard') ? 'bg-white/20' : '' }}">
                        <i class="fas fa-tachometer-alt mr-3"></i>
                        <span>Dashboard</span>
                    </a>

                    <!-- Transaksi -->
                    <a href="{{ route('transactions.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-white/20 transition duration-300 {{ request()->routeIs('transactions.*') ? 'bg-white/20' : '' }}">
                        <i class="fas fa-exchange-alt mr-3"></i>
                        <span>Transaksi</span>
                    </a>

                    <!-- Persetujuan -->
                    @if(auth()->user()->hasRole('gembala-sidang'))
                    <a href="{{ route('approval.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-white/20 transition duration-300 {{ request()->routeIs('approval.*') ? 'bg-white/20' : '' }}">
                        <i class="fas fa-check-circle mr-3"></i>
                        <span>Persetujuan</span>
                    </a>
                    @endif

                    <!-- Realisasi -->
                    <a href="{{ route('realization.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-white/20 transition duration-300 {{ request()->routeIs('realization.*') ? 'bg-white/20' : '' }}">
                        <i class="fas fa-receipt mr-3"></i>
                        <span>Realisasi</span>
                    </a>

                    <!-- Reimbursement -->
                    @if(auth()->user()->hasRole('gembala-sidang'))
                    <a href="{{ route('reimbursement.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-white/20 transition duration-300 {{ request()->routeIs('reimbursement.*') ? 'bg-white/20' : '' }}">
                        <i class="fas fa-money-bill-wave mr-3"></i>
                        <span>Reimbursement</span>
                    </a>
                    @endif

                    <!-- Laporan -->
                    <a href="{{ route('reports.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-white/20 transition duration-300 {{ request()->routeIs('reports.*') ? 'bg-white/20' : '' }}">
                        <i class="fas fa-chart-line mr-3"></i>
                        <span>Laporan</span>
                    </a>

                    <!-- POS Management -->
                    @if(auth()->user()->hasRole('gembala-sidang'))
                    <a href="{{ route('pos.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-white/20 transition duration-300 {{ request()->routeIs('pos.*') ? 'bg-white/20' : '' }}">
                        <i class="fas fa-coins mr-3"></i>
                        <span>Kelola POS</span>
                    </a>
                    @endif

                    <!-- Income Sources Management -->
                    @if(auth()->user()->hasPermissionTo('manage-income-sources'))
                    <a href="{{ route('income-sources.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-white/20 transition duration-300 {{ request()->routeIs('income-sources.*') ? 'bg-white/20' : '' }}">
                        <i class="fas fa-list-alt mr-3"></i>
                        <span>Kelola Sumber Pemasukan</span>
                    </a>
                    @endif

                    <!-- User Management -->
                    @if(auth()->user()->hasRole('gembala-sidang'))
                    <a href="{{ route('users.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-white/20 transition duration-300 {{ request()->routeIs('users.*') ? 'bg-white/20' : '' }}">
                        <i class="fas fa-users mr-3"></i>
                        <span>Kelola User</span>
                    </a>
                    @endif

                    <!-- Kas Kecil -->
                    <a href="{{ route('kas-kecil.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-white/20 transition duration-300 {{ request()->routeIs('kas-kecil.*') ? 'bg-white/20' : '' }}">
                        <i class="fas fa-wallet mr-3"></i>
                        <span>Kas Kecil</span>
                    </a>

                    <!-- Setup Saldo Awal -->
                    @if(auth()->user()->hasPermissionTo('manage-setup'))
                    <a href="{{ route('setup.initial-balance') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-white/20 transition duration-300 {{ request()->routeIs('setup.*') ? 'bg-white/20' : '' }}">
                        <i class="fas fa-coins mr-3"></i>
                        <span>Setup Saldo Awal</span>
                    </a>
                    @endif
                </nav>
            </div>

            <!-- User Info -->
            <div class="absolute bottom-0 left-0 right-0 p-6 border-t border-white/20">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-user text-white"></i>
                    </div>
                    <div class="flex-1">
                        <p class="font-medium">{{ auth()->user()->name }}</p>
                        <p class="text-blue-200 text-sm">{{ auth()->user()->getRoleNames()->first() }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <button type="submit" class="w-full bg-red-500/20 text-red-200 px-4 py-2 rounded-lg hover:bg-red-500/30 transition duration-300 flex items-center justify-center">
                        <i class="fas fa-sign-out-alt mr-2"></i>
                        Logout
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col lg:ml-0">
            <!-- Top Bar -->
            <header class="bg-white shadow-sm border-b border-gray-200 px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <!-- Mobile menu button -->
                        <button id="mobile-menu-btn" class="lg:hidden text-gray-600 hover:text-gray-900 mr-4">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        <h2 class="text-2xl font-bold text-gray-900">@yield('page-title', 'Dashboard')</h2>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <!-- Notifications -->
                        <div class="relative">
                            <button class="text-gray-600 hover:text-gray-900 p-2">
                                <i class="fas fa-bell text-xl"></i>
                                <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">3</span>
                            </button>
                        </div>
                        
                        <!-- User Avatar -->
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-gradient-to-r from-purple-500 to-blue-500 rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-white text-sm"></i>
                            </div>
                            <span class="text-gray-700 font-medium">{{ auth()->user()->name }}</span>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 p-6 overflow-y-auto">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Mobile Sidebar Overlay -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden lg:hidden"></div>

    <script>
        // Font Awesome fallback check
        document.addEventListener('DOMContentLoaded', function() {
            // Check if Font Awesome is loaded
            const testIcon = document.createElement('i');
            testIcon.className = 'fas fa-check';
            testIcon.style.position = 'absolute';
            testIcon.style.left = '-9999px';
            document.body.appendChild(testIcon);
            
            const computedStyle = window.getComputedStyle(testIcon, ':before');
            const fontFamily = computedStyle.getPropertyValue('font-family');
            
            if (!fontFamily.includes('Font Awesome')) {
                console.warn('Font Awesome not loaded, using fallback');
                // Add fallback styles
                const style = document.createElement('style');
                style.textContent = `
                    .fas::before { content: "✓"; }
                    .fa-coins::before { content: "💰"; }
                    .fa-cog::before { content: "⚙"; }
                    .fa-calendar-alt::before { content: "📅"; }
                    .fa-sticky-note::before { content: "📝"; }
                    .fa-info-circle::before { content: "ℹ"; }
                    .fa-calendar-check::before { content: "✅"; }
                    .fa-table::before { content: "📊"; }
                    .fa-money-bill-wave::before { content: "💵"; }
                    .fa-check-circle::before { content: "✅"; }
                    .fa-exclamation::before { content: "⚠"; }
                    .fa-calculator::before { content: "🧮"; }
                    .fa-save::before { content: "💾"; }
                    .fa-arrow-left::before { content: "←"; }
                    .fa-spinner::before { content: "⟳"; }
                `;
                document.head.appendChild(style);
            }
            
            document.body.removeChild(testIcon);
        });

        // Mobile sidebar toggle
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        });

        // Close sidebar when clicking overlay
        document.getElementById('sidebar-overlay').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        });

        // Auto-close sidebar on mobile when clicking menu items
        document.querySelectorAll('nav a').forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth < 1024) {
                    const sidebar = document.getElementById('sidebar');
                    const overlay = document.getElementById('sidebar-overlay');
                    
                    sidebar.classList.add('-translate-x-full');
                    overlay.classList.add('hidden');
                }
            });
        });
    </script>

    @yield('scripts')
</body>
</html>
