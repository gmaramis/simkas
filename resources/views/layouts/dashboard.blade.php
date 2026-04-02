<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Simkas - Dashboard')</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    
    <!-- Optimasi: Preconnect untuk CDN -->
    <link rel="preconnect" href="https://cdn.tailwindcss.com">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <link rel="dns-prefetch" href="https://cdn.tailwindcss.com">
    <link rel="dns-prefetch" href="https://cdnjs.cloudflare.com">
    <link rel="dns-prefetch" href="https://unpkg.com">
    
    <!-- Tailwind CSS - Optimasi: Load dari CDN dengan integrity check -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Alpine.js - Optimasi: Load dengan defer -->
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    
    <!-- Font Awesome - Optimasi: Hanya load sekali, dengan fallback -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" integrity="sha512-Fo3rlrZj/k7ujTnHg4CGR2D7kSs0v4LLanw2qksYuRlEzO+tcaEPQogQ0KaoGN26/zrn20ImR1DfuLWnOo7aBA==" crossorigin="anonymous" referrerpolicy="no-referrer">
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

        .sidebar-transition {
            transition: transform 0.25s ease-out;
        }

        .sidebar-shell {
            box-sizing: border-box;
        }

        /*
         * Isi sidebar: flex-1 + min-h-0 di wrapper mengikat tinggi ke viewport (bukan height:100% yang sering gagal).
         * Grid baris tengah minmax(0,1fr) memaksa menu scroll; footer selalu di bawah, tidak menindih link.
         */
        #sidebar .sidebar-body {
            box-sizing: border-box;
            flex: 1 1 0;
            flex-basis: 0;
            min-height: 0;
            min-width: 0;
            width: 100%;
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            grid-template-rows: auto minmax(0, 1fr) auto;
            overflow: hidden;
        }

        #sidebar .app-sidebar-brand {
            grid-row: 1;
            padding-top: max(1.25rem, env(safe-area-inset-top, 0px));
        }

        #sidebar .app-sidebar-nav {
            grid-row: 2;
            min-height: 0;
            min-width: 0;
            overflow-x: hidden;
            overflow-y: auto;
            overscroll-behavior: contain;
            -webkit-overflow-scrolling: touch;
            scrollbar-gutter: stable;
        }

        #sidebar .app-sidebar-footer {
            grid-row: 3;
        }

        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-50 overflow-x-hidden">
    <div id="dashboard-shell" class="relative flex w-full min-h-[100dvh] flex-row items-stretch lg:h-[100dvh] lg:max-h-[100dvh] lg:overflow-hidden">
        <!-- Sidebar: mobile = overlay (fixed, tidak ikut flex width); lg = kolom biasa -->
        <aside id="sidebar" class="sidebar-shell sidebar-transition flex flex-col fixed top-0 left-0 z-50 h-[100dvh] max-h-[100dvh] w-64 max-w-[85vw] shrink-0 -translate-x-full transform overflow-hidden pb-[env(safe-area-inset-bottom,0px)] shadow-xl lg:relative lg:top-auto lg:left-auto lg:h-auto lg:max-h-none lg:min-h-[100dvh] lg:translate-x-0 lg:shadow-none">
            <div class="sidebar-body bg-gradient-to-b from-purple-600 via-blue-600 to-indigo-700 text-white">
                <div class="app-sidebar-brand border-b border-white/20 bg-purple-600/40 px-4 pb-4 sm:px-5 sm:pb-5">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/simkas-logo.png') }}" alt="Simkas" class="h-10 w-10 shrink-0 rounded-lg bg-white/10 object-contain">
                        <div class="min-w-0 flex-1">
                            <p class="text-base font-bold leading-tight text-white sm:text-lg">Simkas</p>
                            <p class="mt-0.5 text-[11px] leading-snug text-blue-100 sm:text-xs">Sistem Keuangan Gereja</p>
                        </div>
                    </div>
                </div>

                <nav class="app-sidebar-nav px-3 py-2 sm:py-3" aria-label="Menu utama">
                <div class="space-y-0.5">
                    <!-- Dashboard -->
                    <a href="{{ route('dashboard') }}" class="flex items-start gap-2 rounded-lg px-4 py-2.5 text-sm leading-snug hover:bg-white/20 transition duration-300 sm:py-3 {{ request()->routeIs('dashboard') ? 'bg-white/20' : '' }}">
                        <i class="fas fa-tachometer-alt mt-0.5 w-4 shrink-0 text-center opacity-90"></i>
                        <span class="min-w-0 flex-1">Dashboard</span>
                    </a>

                    <!-- Transaksi -->
                    @if(auth()->user()->hasRole('admin') || auth()->user()->hasAnyPermission(['view-all-transactions', 'create-transactions']))
                        <a href="{{ route('transactions.index') }}" class="flex items-start gap-2 rounded-lg px-4 py-2.5 text-sm leading-snug hover:bg-white/20 transition duration-300 sm:py-3 {{ request()->routeIs('transactions.*') ? 'bg-white/20' : '' }}">
                            <i class="fas fa-exchange-alt mt-0.5 w-4 shrink-0 text-center opacity-90"></i>
                            <span class="min-w-0 flex-1">Transaksi</span>
                        </a>
                    @endif

                    <!-- Persetujuan -->
                    @if(auth()->user()->hasRole('admin') || auth()->user()->hasAnyPermission(['approve-expenses', 'approve-expense-request']))
                        <a href="{{ route('approval.index') }}" class="flex items-start gap-2 rounded-lg px-4 py-2.5 text-sm leading-snug hover:bg-white/20 transition duration-300 sm:py-3 {{ request()->routeIs('approval.*') ? 'bg-white/20' : '' }}">
                            <i class="fas fa-check-circle mt-0.5 w-4 shrink-0 text-center opacity-90"></i>
                            <span class="min-w-0 flex-1">Persetujuan</span>
                        </a>
                    @endif

                    <!-- Realisasi -->
                    @if(auth()->user()->hasRole('admin') || auth()->user()->hasPermissionTo('realize-expenses'))
                        <a href="{{ route('realization.index') }}" class="flex items-start gap-2 rounded-lg px-4 py-2.5 text-sm leading-snug hover:bg-white/20 transition duration-300 sm:py-3 {{ request()->routeIs('realization.*') ? 'bg-white/20' : '' }}">
                            <i class="fas fa-receipt mt-0.5 w-4 shrink-0 text-center opacity-90"></i>
                            <span class="min-w-0 flex-1">Realisasi</span>
                            @if(!empty($pendingRealizationCount) && $pendingRealizationCount > 0)
                                <span class="mt-0.5 shrink-0 rounded-full bg-amber-400 px-2 py-0.5 text-xs font-semibold text-indigo-900" title="{{ $pendingRealizationCount }} belum direalisasi">{{ $pendingRealizationCount > 9 ? '9+' : $pendingRealizationCount }}</span>
                            @endif
                        </a>
                    @endif

                    <!-- Reimbursement -->
                    @if(auth()->user()->hasRole('admin') || auth()->user()->hasPermissionTo('manage-reimbursements'))
                        <a href="{{ route('reimbursement.index') }}" class="flex items-start gap-2 rounded-lg px-4 py-2.5 text-sm leading-snug hover:bg-white/20 transition duration-300 sm:py-3 {{ request()->routeIs('reimbursement.*') ? 'bg-white/20' : '' }}">
                            <i class="fas fa-money-bill-wave mt-0.5 w-4 shrink-0 text-center opacity-90"></i>
                            <span class="min-w-0 flex-1">Reimbursement</span>
                        </a>
                    @endif

                    <!-- Laporan -->
                    @if(auth()->user()->hasRole('admin') || auth()->user()->hasPermissionTo('view-reports'))
                        <a href="{{ route('reports.index') }}" class="flex items-start gap-2 rounded-lg px-4 py-2.5 text-sm leading-snug hover:bg-white/20 transition duration-300 sm:py-3 {{ request()->routeIs('reports.*') ? 'bg-white/20' : '' }}">
                            <i class="fas fa-chart-line mt-0.5 w-4 shrink-0 text-center opacity-90"></i>
                            <span class="min-w-0 flex-1">Laporan</span>
                        </a>
                    @endif

                    @if(auth()->user()->hasPermissionTo('manage-book-periods'))
                        <a href="{{ route('book-periods.index') }}" class="flex items-start gap-2 rounded-lg px-4 py-2.5 text-sm leading-snug hover:bg-white/20 transition duration-300 sm:py-3 {{ request()->routeIs('book-periods.*') ? 'bg-white/20' : '' }}">
                            <i class="fas fa-book mt-0.5 w-4 shrink-0 text-center opacity-90"></i>
                            <span class="min-w-0 flex-1">Tutup buku</span>
                        </a>
                    @endif

                    <!-- POS Management -->
                    @if(auth()->user()->hasRole('admin') || auth()->user()->hasPermissionTo('manage-pos'))
                        <a href="{{ route('pos.index') }}" class="flex items-start gap-2 rounded-lg px-4 py-2.5 text-sm leading-snug hover:bg-white/20 transition duration-300 sm:py-3 {{ request()->routeIs('pos.*') ? 'bg-white/20' : '' }}">
                            <i class="fas fa-coins mt-0.5 w-4 shrink-0 text-center opacity-90"></i>
                            <span class="min-w-0 flex-1">Kelola POS</span>
                        </a>
                    @endif

                    <!-- Income Sources Management -->
                    @if(auth()->user()->hasPermissionTo('manage-income-sources'))
                        <a href="{{ route('income-sources.index') }}" class="flex items-start gap-2 rounded-lg px-4 py-2.5 text-sm leading-snug hover:bg-white/20 transition duration-300 sm:py-3 {{ request()->routeIs('income-sources.*') ? 'bg-white/20' : '' }}">
                            <i class="fas fa-list-alt mt-0.5 w-4 shrink-0 text-center opacity-90"></i>
                            <span class="min-w-0 flex-1">Jenis Kolekte</span>
                        </a>
                    @endif

                    <!-- User Management -->
                    @if(auth()->user()->hasRole('admin') || auth()->user()->hasPermissionTo('manage-users'))
                        <a href="{{ route('users.index') }}" class="flex items-start gap-2 rounded-lg px-4 py-2.5 text-sm leading-snug hover:bg-white/20 transition duration-300 sm:py-3 {{ request()->routeIs('users.*') ? 'bg-white/20' : '' }}">
                            <i class="fas fa-users mt-0.5 w-4 shrink-0 text-center opacity-90"></i>
                            <span class="min-w-0 flex-1">Kelola User</span>
                        </a>
                        <a href="{{ route('admin.rbac.index') }}" class="flex items-start gap-2 rounded-lg px-4 py-2.5 text-sm leading-snug hover:bg-white/20 transition duration-300 sm:py-3 {{ request()->routeIs('admin.rbac.*') ? 'bg-white/20' : '' }}">
                            <i class="fas fa-user-shield mt-0.5 w-4 shrink-0 text-center opacity-90"></i>
                            <span class="min-w-0 flex-1">Peran & Hak Akses</span>
                        </a>
                    @endif

                    <!-- Kas Kecil -->
                    <a href="{{ route('kas-kecil.index') }}" class="flex items-start gap-2 rounded-lg px-4 py-2.5 text-sm leading-snug hover:bg-white/20 transition duration-300 sm:py-3 {{ request()->routeIs('kas-kecil.*') ? 'bg-white/20' : '' }}">
                        <i class="fas fa-wallet mt-0.5 w-4 shrink-0 text-center opacity-90"></i>
                        <span class="min-w-0 flex-1 flex flex-wrap items-center gap-1.5">
                            Kas Kecil
                            @if(($kasKecilMissingReceiptCount ?? 0) > 0 && (auth()->user()->hasRole('admin') || auth()->user()->hasPermissionTo('manage-kas-kecil')))
                                <span class="inline-flex items-center rounded-full bg-rose-500 px-1.5 py-0.5 text-[0.65rem] font-bold leading-none text-white" title="{{ $kasKecilMissingReceiptCount }} pengeluaran tanpa nota (bulan ini)">{{ $kasKecilMissingReceiptCount > 9 ? '9+' : $kasKecilMissingReceiptCount }}</span>
                            @endif
                        </span>
                    </a>

                    <!-- Kategori Kas Kecil (Pengeluaran) -->
                    @if(auth()->user()->hasPermissionTo('manage-kas-kecil'))
                        <a href="{{ route('kas-kecil.settings') }}" class="flex items-start gap-2 rounded-lg px-4 py-2.5 text-sm leading-snug hover:bg-white/20 transition duration-300 sm:py-3 {{ request()->routeIs('kas-kecil.settings') ? 'bg-white/20' : '' }}">
                            <i class="fas fa-cog mt-0.5 w-4 shrink-0 text-center opacity-90"></i>
                            <span class="min-w-0 flex-1">Pengaturan Kas Kecil</span>
                        </a>
                        <a href="{{ route('kas-kecil.categories.index') }}" class="flex items-start gap-2 rounded-lg px-4 py-2.5 text-sm leading-snug hover:bg-white/20 transition duration-300 sm:py-3 {{ request()->routeIs('kas-kecil.categories.*') ? 'bg-white/20' : '' }}">
                            <i class="fas fa-tags mt-0.5 w-4 shrink-0 text-center opacity-90"></i>
                            <span class="min-w-0 flex-1">Kategori Kas Kecil</span>
                        </a>
                    @endif

                    <!-- Setup Saldo Awal -->
                    @if(auth()->user()->hasAnyPermission(['manage-setup', 'setup-initial-balance']))
                        <a href="{{ route('setup.initial-balance') }}" class="flex items-start gap-2 rounded-lg px-4 py-2.5 text-sm leading-snug hover:bg-white/20 transition duration-300 sm:py-3 {{ request()->routeIs('setup.*') ? 'bg-white/20' : '' }}">
                            <i class="fas fa-coins mt-0.5 w-4 shrink-0 text-center opacity-90"></i>
                            <span class="min-w-0 flex-1">Setup Saldo Awal</span>
                        </a>
                    @endif
                </div>
                </nav>

                <div class="app-sidebar-footer border-t border-white/20 bg-indigo-900 p-3 sm:p-4">
                    <div class="mb-2 flex items-start gap-2.5 sm:mb-3 sm:gap-3">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white/20">
                            <i class="fas fa-user text-sm text-white"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="break-words text-sm font-medium leading-snug text-white">{{ auth()->user()->name }}</p>
                            <p class="mt-0.5 break-words text-xs leading-snug text-blue-100">{{ auth()->user()->getRoleNames()->first() ?? 'User' }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-lg bg-red-500/25 px-3 py-2.5 text-sm font-medium text-red-100 transition hover:bg-red-500/35">
                            <i class="fas fa-sign-out-alt"></i>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Kolom utama: min-w-0 wajib supaya flex tidak ‘bocor’ lebar; min-h-0 supaya scroll tepat -->
        <div class="flex min-w-0 min-h-0 flex-1 flex-col w-full lg:min-h-[100dvh]">
            <!-- Top Bar -->
            <header class="shrink-0 bg-white shadow-sm border-b border-gray-200 px-4 py-3 sm:px-6 sm:py-4">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex min-w-0 flex-1 items-center gap-2 sm:gap-4">
                        <button type="button" id="mobile-menu-btn" class="lg:hidden shrink-0 rounded-lg p-2 text-gray-600 hover:bg-gray-100 hover:text-gray-900" aria-controls="sidebar" aria-expanded="false" aria-label="Buka menu navigasi">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        <h2 class="min-w-0 truncate text-lg font-bold text-gray-900 sm:text-2xl">@yield('page-title', 'Dashboard')</h2>
                    </div>

                    <div class="flex shrink-0 items-center gap-2 sm:gap-4">
                        @if(auth()->user()->hasRole('admin') || auth()->user()->hasAnyPermission(['approve-expenses', 'approve-expense-request']))
                        <a href="{{ route('approval.index') }}" class="relative p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition" title="{{ ($pendingApprovalCount ?? 0) > 0 ? ($pendingApprovalCount ?? 0) . ' pengajuan menunggu persetujuan' : 'Persetujuan' }}">
                            <i class="fas fa-bell text-xl"></i>
                            @if(($pendingApprovalCount ?? 0) > 0)
                            <span class="absolute -top-0.5 -right-0.5 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center font-medium">{{ $pendingApprovalCount > 9 ? '9+' : $pendingApprovalCount }}</span>
                            @endif
                        </a>
                        @endif

                        @if(auth()->user()->hasRole('admin') || auth()->user()->hasPermissionTo('realize-expenses'))
                        <a href="{{ route('realization.index') }}" class="relative p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition" title="{{ ($pendingRealizationCount ?? 0) > 0 ? ($pendingRealizationCount ?? 0) . ' pengajuan belum direalisasi' : 'Realisasi' }}">
                            <i class="fas fa-receipt text-xl"></i>
                            @if(($pendingRealizationCount ?? 0) > 0)
                            <span class="absolute -top-0.5 -right-0.5 bg-orange-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center font-medium">{{ $pendingRealizationCount > 9 ? '9+' : $pendingRealizationCount }}</span>
                            @endif
                        </a>
                        @endif

                        <!-- User Menu Dropdown: nama selalu tampil di mobile agar tidak hanya avatar kosong jika Font Awesome lambat/gagal -->
                        <div class="relative" x-data="{ open: false }">
                            <button type="button" @click="open = !open" @click.outside="open = false" class="flex min-w-0 max-w-full items-center gap-1.5 rounded-lg px-1.5 py-1.5 sm:gap-2 sm:px-2 hover:bg-gray-100 transition" aria-label="Menu akun, {{ auth()->user()->name }}">
                                <span class="min-w-0 max-w-[6.5rem] truncate text-left text-sm font-medium text-gray-700 sm:max-w-[10rem] md:max-w-[14rem]">{{ auth()->user()->name }}</span>
                                <span class="hidden shrink-0 text-sm text-gray-500 lg:inline">({{ auth()->user()->getRoleNames()->first() ?? 'User' }})</span>
                                @if(auth()->user()->profile_photo_url)
                                    <img src="{{ auth()->user()->profile_photo_url }}" alt="" class="h-9 w-9 shrink-0 rounded-full border-2 border-gray-200 object-cover">
                                @else
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-r from-purple-500 to-blue-500 text-white" aria-hidden="true">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5" aria-hidden="true">
                                            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                                        </svg>
                                    </div>
                                @endif
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-3.5 w-3.5 shrink-0 text-gray-400 transition-transform sm:h-4 sm:w-4" :class="open ? 'rotate-180' : ''" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M12.53 16.28a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 1 1 1.06 1.06l-7.5 7.5Z" clip-rule="evenodd" />
                                </svg>
                            </button>
                            <div x-show="open" x-cloak x-transition
                                class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-lg border border-gray-200 py-2 z-50">
                                <div class="px-4 py-3 border-b border-gray-100">
                                    <p class="font-medium text-gray-900 truncate">{{ auth()->user()->name }}</p>
                                    <p class="text-sm text-gray-500 truncate">{{ auth()->user()->email }}</p>
                                </div>
                                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-2.5 text-gray-700 hover:bg-gray-50">
                                    <i class="fas fa-camera w-5 text-gray-500"></i>
                                    <span>Ganti Foto Profil</span>
                                </a>
                                <a href="{{ route('profile.edit') }}#password" class="flex items-center gap-2 px-4 py-2.5 text-gray-700 hover:bg-gray-50">
                                    <i class="fas fa-key w-5 text-gray-500"></i>
                                    <span>Ganti Password</span>
                                </a>
                                <form method="POST" action="{{ route('logout') }}" class="border-t border-gray-100">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-2 px-4 py-2.5 text-red-600 hover:bg-red-50 text-left">
                                        <i class="fas fa-sign-out-alt w-5"></i>
                                        <span>Logout</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 min-h-0 overflow-y-auto p-4 sm:p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Mobile Sidebar Overlay -->
    <div id="sidebar-overlay" role="presentation" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden transition-opacity"></div>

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

        // Mobile sidebar: sinkronkan translate + overlay, scoped ke #sidebar saja
        document.addEventListener('DOMContentLoaded', function() {
            var sidebar = document.getElementById('sidebar');
            var overlay = document.getElementById('sidebar-overlay');
            var menuBtn = document.getElementById('mobile-menu-btn');
            if (!sidebar || !overlay || !menuBtn) return;

            var mqLarge = window.matchMedia('(min-width: 1024px)');

            function isLargeScreen() {
                return mqLarge.matches;
            }

            function setMenuButtonExpanded(expanded) {
                menuBtn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
            }

            function closeMobileSidebar() {
                if (isLargeScreen()) {
                    overlay.classList.add('hidden');
                    document.body.classList.remove('overflow-hidden');
                    setMenuButtonExpanded(false);
                    return;
                }
                sidebar.classList.add('-translate-x-full');
                sidebar.classList.remove('translate-x-0');
                overlay.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
                setMenuButtonExpanded(false);
            }

            function openMobileSidebar() {
                if (isLargeScreen()) return;
                sidebar.classList.remove('-translate-x-full');
                sidebar.classList.add('translate-x-0');
                overlay.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
                setMenuButtonExpanded(true);
            }

            function toggleMobileSidebar() {
                if (isLargeScreen()) return;
                if (sidebar.classList.contains('-translate-x-full')) {
                    openMobileSidebar();
                } else {
                    closeMobileSidebar();
                }
            }

            menuBtn.addEventListener('click', function(e) {
                e.preventDefault();
                toggleMobileSidebar();
            });

            overlay.addEventListener('click', closeMobileSidebar);

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && !isLargeScreen() && !overlay.classList.contains('hidden')) {
                    closeMobileSidebar();
                }
            });

            function onViewportCrossBreakpoint() {
                if (isLargeScreen()) {
                    overlay.classList.add('hidden');
                    document.body.classList.remove('overflow-hidden');
                    sidebar.classList.remove('translate-x-0');
                    setMenuButtonExpanded(false);
                } else {
                    closeMobileSidebar();
                }
            }
            if (typeof mqLarge.addEventListener === 'function') {
                mqLarge.addEventListener('change', onViewportCrossBreakpoint);
            } else if (typeof mqLarge.addListener === 'function') {
                mqLarge.addListener(onViewportCrossBreakpoint);
            }

            sidebar.querySelectorAll('nav a').forEach(function(link) {
                link.addEventListener('click', function() {
                    if (!isLargeScreen()) closeMobileSidebar();
                });
            });
        });
    </script>

    @yield('scripts')
</body>
</html>
