@extends('layouts.app')

@section('title', 'Simkas - Sistem Keuangan Gereja')

@section('content')
<!-- Navigation -->
<nav class="bg-gradient-to-r from-purple-600 via-blue-600 to-indigo-600 shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <h1 class="text-2xl font-bold text-white">
                        <i class="fas fa-church mr-2"></i>Simkas
                    </h1>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <a href="{{ route('login') }}" class="bg-white text-purple-600 px-6 py-2 rounded-full hover:bg-gray-100 transition duration-300 font-semibold shadow-lg">
                    <i class="fas fa-sign-in-alt mr-2"></i>Masuk
                </a>
            </div>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="bg-gradient-to-br from-purple-600 via-blue-600 to-indigo-800 text-white py-20 relative overflow-hidden">
    <!-- Background Elements -->
    <div class="absolute inset-0">
        <div class="absolute top-10 left-10 w-20 h-20 bg-white/10 rounded-full animate-bounce"></div>
        <div class="absolute top-32 right-20 w-16 h-16 bg-white/5 rounded-full animate-pulse"></div>
        <div class="absolute bottom-20 left-1/4 w-12 h-12 bg-white/10 rounded-full animate-ping"></div>
        <div class="absolute bottom-32 right-1/3 w-8 h-8 bg-white/5 rounded-full animate-bounce"></div>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-5xl md:text-6xl font-bold mb-6 bg-gradient-to-r from-white to-blue-100 bg-clip-text text-transparent">
            Sistem Keuangan Gereja
        </h1>
        <p class="text-xl md:text-2xl mb-8 text-blue-100 max-w-3xl mx-auto">
            Kelola keuangan gereja dengan mudah, transparan, dan akuntabel menggunakan teknologi modern
        </p>
        <a href="{{ route('login') }}" class="bg-gradient-to-r from-pink-500 to-purple-600 text-white px-8 py-4 rounded-full font-semibold hover:from-pink-600 hover:to-purple-700 transition duration-300 inline-flex items-center shadow-lg hover:shadow-xl transform hover:scale-105">
            <i class="fas fa-rocket mr-2"></i>Masuk ke Sistem
        </a>
    </div>
</section>

<!-- Features Section -->
<section class="py-20 bg-gradient-to-br from-gray-50 via-blue-50 to-purple-50 relative overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-5">
        <div class="absolute top-0 left-0 w-full h-full" style="background-image: url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23000000" fill-opacity="0.1"%3E%3Ccircle cx="30" cy="30" r="2"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')"></div>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6 bg-gradient-to-r from-purple-600 to-blue-600 bg-clip-text text-transparent">
                Fitur Sistem
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Sistem keuangan gereja yang lengkap dan mudah digunakan dengan teknologi terdepan
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="group bg-gradient-to-br from-blue-50 to-blue-100 p-8 rounded-2xl shadow-lg border border-blue-200 hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 hover:scale-105">
                <div class="text-blue-600 text-5xl mb-6 group-hover:animate-bounce">
                    <i class="fas fa-coins"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4 group-hover:text-blue-600 transition-colors duration-300">Manajemen POS</h3>
                <p class="text-gray-600 leading-relaxed">
                    Kelola berbagai pos keuangan gereja seperti persembahan, misi, dana sosial, perpuluhan, dan youth dengan mudah.
                </p>
                <div class="mt-4 w-0 group-hover:w-full h-1 bg-gradient-to-r from-blue-500 to-blue-600 transition-all duration-500 rounded-full"></div>
            </div>

            <!-- Feature 2 -->
            <div class="group bg-gradient-to-br from-green-50 to-green-100 p-8 rounded-2xl shadow-lg border border-green-200 hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 hover:scale-105">
                <div class="text-green-600 text-5xl mb-6 group-hover:animate-pulse">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4 group-hover:text-green-600 transition-colors duration-300">Sistem Persetujuan</h3>
                <p class="text-gray-600 leading-relaxed">
                    Semua pengeluaran harus mendapat persetujuan gembala sidang untuk menjaga transparansi dan akuntabilitas.
                </p>
                <div class="mt-4 w-0 group-hover:w-full h-1 bg-gradient-to-r from-green-500 to-green-600 transition-all duration-500 rounded-full"></div>
            </div>

            <!-- Feature 3 -->
            <div class="group bg-gradient-to-br from-purple-50 to-purple-100 p-8 rounded-2xl shadow-lg border border-purple-200 hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 hover:scale-105">
                <div class="text-purple-600 text-5xl mb-6 group-hover:animate-spin">
                    <i class="fas fa-receipt"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4 group-hover:text-purple-600 transition-colors duration-300">Nota Pembelian</h3>
                <p class="text-gray-600 leading-relaxed">
                    Setiap pengeluaran wajib disertai nota pembelian untuk menjaga tertib administrasi gereja.
                </p>
                <div class="mt-4 w-0 group-hover:w-full h-1 bg-gradient-to-r from-purple-500 to-purple-600 transition-all duration-500 rounded-full"></div>
            </div>

            <!-- Feature 4 -->
            <div class="group bg-gradient-to-br from-orange-50 to-orange-100 p-8 rounded-2xl shadow-lg border border-orange-200 hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 hover:scale-105">
                <div class="text-orange-600 text-5xl mb-6 group-hover:animate-bounce">
                    <i class="fas fa-wallet"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4 group-hover:text-orange-600 transition-colors duration-300">Kas Kecil</h3>
                <p class="text-gray-600 leading-relaxed">
                    Kelola kas kecil untuk operasional bulanan dan kebutuhan tak terduga dengan sistem persetujuan.
                </p>
                <div class="mt-4 w-0 group-hover:w-full h-1 bg-gradient-to-r from-orange-500 to-orange-600 transition-all duration-500 rounded-full"></div>
            </div>

            <!-- Feature 5 -->
            <div class="group bg-gradient-to-br from-red-50 to-red-100 p-8 rounded-2xl shadow-lg border border-red-200 hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 hover:scale-105">
                <div class="text-red-600 text-5xl mb-6 group-hover:animate-pulse">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4 group-hover:text-red-600 transition-colors duration-300">Laporan Keuangan</h3>
                <p class="text-gray-600 leading-relaxed">
                    Generate laporan keuangan yang detail dan transparan untuk setiap pos keuangan gereja.
                </p>
                <div class="mt-4 w-0 group-hover:w-full h-1 bg-gradient-to-r from-red-500 to-red-600 transition-all duration-500 rounded-full"></div>
            </div>

            <!-- Feature 6 -->
            <div class="group bg-gradient-to-br from-indigo-50 to-indigo-100 p-8 rounded-2xl shadow-lg border border-indigo-200 hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 hover:scale-105">
                <div class="text-indigo-600 text-5xl mb-6 group-hover:animate-bounce">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4 group-hover:text-indigo-600 transition-colors duration-300">Notifikasi WhatsApp</h3>
                <p class="text-gray-600 leading-relaxed">
                    Dapatkan notifikasi real-time melalui WhatsApp untuk persetujuan pengeluaran dan update keuangan.
                </p>
                <div class="mt-4 w-0 group-hover:w-full h-1 bg-gradient-to-r from-indigo-500 to-indigo-600 transition-all duration-500 rounded-full"></div>
            </div>
        </div>
    </div>
</section>

<!-- Benefits Section -->
<section class="py-20 bg-gradient-to-br from-green-50 via-blue-50 to-purple-50 relative overflow-hidden">
    <!-- Background Elements -->
    <div class="absolute inset-0">
        <div class="absolute top-20 left-10 w-32 h-32 bg-gradient-to-r from-green-200 to-blue-200 rounded-full opacity-20 animate-pulse"></div>
        <div class="absolute bottom-20 right-10 w-24 h-24 bg-gradient-to-r from-purple-200 to-pink-200 rounded-full opacity-30 animate-bounce"></div>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6 bg-gradient-to-r from-green-600 to-blue-600 bg-clip-text text-transparent">
                Keunggulan Sistem
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Sistem keuangan gereja yang terpercaya dan mudah digunakan dengan teknologi terdepan
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h3 class="text-3xl font-semibold text-gray-900 mb-8">Transparansi & Akuntabilitas</h3>
                <ul class="space-y-6">
                    <li class="flex items-start group">
                        <div class="flex-shrink-0 w-8 h-8 bg-gradient-to-r from-green-400 to-green-500 rounded-full flex items-center justify-center mr-4 group-hover:from-green-500 group-hover:to-green-600 transition-all duration-300">
                            <i class="fas fa-check text-white text-sm"></i>
                        </div>
                        <span class="text-gray-700 text-lg leading-relaxed group-hover:text-gray-900 transition-colors duration-300">Semua transaksi tercatat dengan detail dan dapat dilacak</span>
                    </li>
                    <li class="flex items-start group">
                        <div class="flex-shrink-0 w-8 h-8 bg-gradient-to-r from-green-400 to-green-500 rounded-full flex items-center justify-center mr-4 group-hover:from-green-500 group-hover:to-green-600 transition-all duration-300">
                            <i class="fas fa-check text-white text-sm"></i>
                        </div>
                        <span class="text-gray-700 text-lg leading-relaxed group-hover:text-gray-900 transition-colors duration-300">Sistem persetujuan yang ketat untuk setiap pengeluaran</span>
                    </li>
                    <li class="flex items-start group">
                        <div class="flex-shrink-0 w-8 h-8 bg-gradient-to-r from-green-400 to-green-500 rounded-full flex items-center justify-center mr-4 group-hover:from-green-500 group-hover:to-green-600 transition-all duration-300">
                            <i class="fas fa-check text-white text-sm"></i>
                        </div>
                        <span class="text-gray-700 text-lg leading-relaxed group-hover:text-gray-900 transition-colors duration-300">Laporan keuangan yang detail dan mudah dipahami</span>
                    </li>
                    <li class="flex items-start group">
                        <div class="flex-shrink-0 w-8 h-8 bg-gradient-to-r from-green-400 to-green-500 rounded-full flex items-center justify-center mr-4 group-hover:from-green-500 group-hover:to-green-600 transition-all duration-300">
                            <i class="fas fa-check text-white text-sm"></i>
                        </div>
                        <span class="text-gray-700 text-lg leading-relaxed group-hover:text-gray-900 transition-colors duration-300">Nota pembelian wajib untuk setiap transaksi</span>
                    </li>
                </ul>
            </div>
            <div class="bg-gradient-to-br from-blue-50 to-indigo-100 p-8 rounded-2xl shadow-2xl border border-blue-200 hover:shadow-3xl transition-all duration-500 transform hover:-translate-y-2">
                <div class="text-center">
                    <div class="text-8xl text-transparent bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text mb-6 animate-pulse">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h4 class="text-2xl font-semibold text-gray-900 mb-4">Keamanan Data</h4>
                    <p class="text-gray-600 text-lg leading-relaxed">Data keuangan gereja terlindungi dengan sistem keamanan yang ketat dan enkripsi tingkat militer</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-pink-500 via-purple-600 to-indigo-700 relative overflow-hidden">
    <!-- Animated Background -->
    <div class="absolute inset-0">
        <div class="absolute top-10 left-10 w-20 h-20 bg-white/10 rounded-full animate-bounce"></div>
        <div class="absolute top-32 right-20 w-16 h-16 bg-white/5 rounded-full animate-pulse"></div>
        <div class="absolute bottom-20 left-1/4 w-12 h-12 bg-white/10 rounded-full animate-ping"></div>
        <div class="absolute bottom-32 right-1/3 w-8 h-8 bg-white/5 rounded-full animate-bounce"></div>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
            Siap Mengelola Keuangan Gereja?
        </h2>
        <p class="text-xl md:text-2xl text-purple-100 mb-12 max-w-4xl mx-auto leading-relaxed">
            Mulai gunakan Simkas hari ini dan rasakan kemudahan dalam mengelola keuangan gereja dengan teknologi terdepan
        </p>
        <a href="{{ route('login') }}" class="bg-gradient-to-r from-yellow-400 to-orange-500 text-white px-12 py-4 rounded-full font-semibold hover:from-yellow-500 hover:to-orange-600 transition-all duration-300 inline-flex items-center text-lg shadow-2xl hover:shadow-3xl transform hover:scale-105">
            <i class="fas fa-rocket mr-3"></i>Masuk ke Sistem
        </a>
        
        <!-- Trust Indicators -->
        <div class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-8 max-w-4xl mx-auto">
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20 hover:bg-white/20 transition-all duration-300">
                <div class="text-4xl font-bold mb-2 text-white">100%</div>
                <div class="text-purple-100">Transparan</div>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20 hover:bg-white/20 transition-all duration-300">
                <div class="text-4xl font-bold mb-2 text-white">24/7</div>
                <div class="text-purple-100">Akses Online</div>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20 hover:bg-white/20 transition-all duration-300">
                <div class="text-4xl font-bold mb-2 text-white">100%</div>
                <div class="text-purple-100">Aman</div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-gradient-to-r from-gray-900 via-purple-900 to-indigo-900 text-white py-16 relative overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 left-0 w-full h-full" style="background-image: url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.1"%3E%3Ccircle cx="30" cy="30" r="1"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')"></div>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h3 class="text-3xl font-bold mb-6">
                <i class="fas fa-church mr-3 text-purple-400"></i>Simkas
            </h3>
            <p class="text-gray-300 mb-8 text-lg max-w-2xl mx-auto">
                Sistem Keuangan Gereja yang Transparan dan Akuntabel
            </p>
            
            <!-- Social Links -->
            <div class="flex justify-center space-x-6 mb-8">
                <a href="#" class="w-12 h-12 bg-gradient-to-r from-purple-600 to-blue-600 rounded-full flex items-center justify-center hover:from-purple-700 hover:to-blue-700 transition-all duration-300 transform hover:scale-110">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="#" class="w-12 h-12 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-full flex items-center justify-center hover:from-blue-600 hover:to-cyan-600 transition-all duration-300 transform hover:scale-110">
                    <i class="fab fa-twitter"></i>
                </a>
                <a href="#" class="w-12 h-12 bg-gradient-to-r from-pink-500 to-purple-500 rounded-full flex items-center justify-center hover:from-pink-600 hover:to-purple-600 transition-all duration-300 transform hover:scale-110">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="#" class="w-12 h-12 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-full flex items-center justify-center hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 transform hover:scale-110">
                    <i class="fab fa-linkedin-in"></i>
                </a>
            </div>
            
            <!-- Copyright -->
            <div class="border-t border-gray-700 pt-8">
                <p class="text-gray-400 text-sm">
                    © 2024 Simkas. Dibuat dengan <span class="text-red-500 animate-pulse">❤️</span> untuk gereja.
                </p>
            </div>
        </div>
    </div>
</footer>
@endsection
