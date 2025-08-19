<x-app-layout>
    <x-slot name="header">
        <div class="bg-gradient-to-br from-gray-900 via-gray-800 to-black border-b border-gray-700/50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                <div class="flex items-center justify-between">
                    <h2 class="font-bold text-2xl text-white leading-tight flex items-center">
                        <div class="w-8 h-8 bg-gradient-to-br from-cyan-500 to-purple-600 rounded-lg flex items-center justify-center mr-3 shadow-lg shadow-cyan-500/20">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                        </div>
                        <span class="bg-gradient-to-r from-cyan-400 to-purple-500 bg-clip-text text-transparent">
                            {{ __('Dashboard Statistik') }}
                        </span>
                    </h2>
                    <div class="flex items-center space-x-3">
                        <div class="hidden sm:flex items-center space-x-1.5 text-xs text-emerald-400 bg-emerald-500/10 px-3 py-1 rounded-full border border-emerald-500/20">
                            <div class="w-1.5 h-1.5 bg-emerald-400 rounded-full animate-pulse"></div>
                            <span>Online</span>
                        </div>
                        <div class="text-sm text-gray-300 bg-gray-800/50 px-3 py-1 rounded-full border border-gray-700">
                            {{ now()->format('d M Y') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-gradient-to-br from-gray-900 via-gray-800 to-black min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Welcome Section -->
            <div class="bg-gray-800/60 backdrop-blur-sm overflow-hidden shadow-2xl sm:rounded-2xl mb-8 border border-gray-700/50">
                <div class="p-8 text-white">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h3 class="text-3xl font-bold bg-gradient-to-r from-cyan-400 via-blue-500 to-purple-600 bg-clip-text text-transparent">
                                Selamat datang, {{ Auth::user()->name }}! 🌙
                            </h3>
                            <p class="mt-2 text-gray-300 text-lg">Pantau perjalanan Anda dengan statistik terkini dalam mode gelap</p>
                        </div>
                        <div class="hidden md:block">
                            <div class="w-24 h-24 bg-gradient-to-br from-cyan-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-2xl border border-cyan-400/20">
                                <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Catatan Card -->
                <div class="group relative bg-gray-800/80 backdrop-blur-sm p-6 rounded-2xl shadow-2xl hover:shadow-cyan-500/20 transition-all duration-300 border border-gray-700/50 overflow-hidden hover:border-cyan-500/50">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-cyan-500/20 to-blue-600/30 rounded-full -mr-16 -mt-16 transition-transform group-hover:scale-110"></div>
                    <div class="relative">
                        <div class="flex items-center justify-between mb-4">
                            <div class="p-3 bg-cyan-500/20 rounded-xl border border-cyan-500/30">
                                <svg class="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <span class="text-xs bg-cyan-500/20 text-cyan-300 px-2 py-1 rounded-full font-medium border border-cyan-500/30">Total</span>
                        </div>
                        <h4 class="text-sm font-semibold text-gray-300 mb-1">Total Catatan</h4>
                        <p class="text-3xl font-bold text-cyan-400">{{ $totalCatatan }}</p>
                        <div class="mt-2 flex items-center text-xs text-green-400">
                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M3.293 9.707a1 1 0 010-1.414l6-6a1 1 0 011.414 0l6 6a1 1 0 01-1.414 1.414L11 5.414V17a1 1 0 11-2 0V5.414L4.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            Semua perjalanan
                        </div>
                    </div>
                </div>

                <!-- Catatan Bulan Ini Card -->
                <div class="group relative bg-gray-800/80 backdrop-blur-sm p-6 rounded-2xl shadow-2xl hover:shadow-emerald-500/20 transition-all duration-300 border border-gray-700/50 overflow-hidden hover:border-emerald-500/50">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-emerald-500/20 to-green-600/30 rounded-full -mr-16 -mt-16 transition-transform group-hover:scale-110"></div>
                    <div class="relative">
                        <div class="flex items-center justify-between mb-4">
                            <div class="p-3 bg-emerald-500/20 rounded-xl border border-emerald-500/30">
                                <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <span class="text-xs bg-emerald-500/20 text-emerald-300 px-2 py-1 rounded-full font-medium border border-emerald-500/30">{{ now()->format('M') }}</span>
                        </div>
                        <h4 class="text-sm font-semibold text-gray-300 mb-1">Catatan Bulan Ini</h4>
                        <!-- Tampilkan data dari controller -->
                        <p class="text-3xl font-bold text-emerald-400">{{ $catatanBulanIni }}</p>
                        <div class="mt-2 flex items-center text-xs text-gray-400">
                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                            </svg>
                            {{ now()->format('F Y') }}
                        </div>
                    </div>
                </div>

                <!-- Tujuan Terpopuler Card -->
                <div class="group relative bg-gray-800/80 backdrop-blur-sm p-6 rounded-2xl shadow-2xl hover:shadow-purple-500/20 transition-all duration-300 border border-gray-700/50 overflow-hidden hover:border-purple-500/50">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-purple-500/20 to-pink-600/30 rounded-full -mr-16 -mt-16 transition-transform group-hover:scale-110"></div>
                    <div class="relative">
                        <div class="flex items-center justify-between mb-4">
                            <div class="p-3 bg-purple-500/20 rounded-xl border border-purple-500/30">
                                <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                                </svg>
                            </div>
                            <span class="text-xs bg-purple-500/20 text-purple-300 px-2 py-1 rounded-full font-medium border border-purple-500/30">Top</span>
                        </div>
                        <h4 class="text-sm font-semibold text-gray-300 mb-1">Tujuan Terpopuler</h4>
                        <!-- Tampilkan data dari controller, dengan pengecekan -->
                        @if ($tujuanPopuler)
                            <p class="text-2xl font-bold text-purple-400">{{ $tujuanPopuler->tujuan }}</p>
                            <div class="mt-2 flex items-center text-xs text-gray-400">
                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                                </svg>
                                {{ $tujuanPopuler->total }} Catatan
                            </div>
                        @else
                            <p class="text-2xl font-bold text-purple-400">-</p>
                            <div class="mt-2 flex items-center text-xs text-gray-400">
                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                                </svg>
                                Belum ada data
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Quick Stats Card -->
                <div class="group relative bg-gray-800/80 backdrop-blur-sm p-6 rounded-2xl shadow-2xl hover:shadow-orange-500/20 transition-all duration-300 border border-gray-700/50 overflow-hidden hover:border-orange-500/50">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-orange-500/20 to-red-600/30 rounded-full -mr-16 -mt-16 transition-transform group-hover:scale-110"></div>
                    <div class="relative">
                        <div class="flex items-center justify-between mb-4">
                            <div class="p-3 bg-orange-500/20 rounded-xl border border-orange-500/30">
                                <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                </svg>
                            </div>
                            <span class="text-xs bg-orange-500/20 text-orange-300 px-2 py-1 rounded-full font-medium border border-orange-500/30">Trend</span>
                        </div>
                        <h4 class="text-sm font-semibold text-gray-300 mb-1">Aktivitas</h4>
                        <p class="text-3xl font-bold text-orange-400">
                            @if($totalCatatan > 0)
                                <span class="text-green-400">↗</span> Aktif
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </p>
                        <div class="mt-2 flex items-center text-xs text-gray-400">
                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                            </svg>
                            Status perjalanan
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Quick Actions Card -->
                <div class="bg-gray-800/60 backdrop-blur-sm p-6 rounded-2xl shadow-2xl border border-gray-700/50">
                    <h4 class="text-xl font-bold text-white mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        Aksi Cepat
                    </h4>
                    <div class="grid grid-cols-2 gap-4">
                        <a href="{{ route('catatan.create') }}" class="group bg-gradient-to-r from-cyan-600 to-blue-700 text-white p-4 rounded-xl hover:shadow-2xl hover:shadow-cyan-500/25 transition-all duration-300 hover:-translate-y-1 border border-cyan-500/30">
                            <div class="flex items-center">
                                <svg class="w-6 h-6 mr-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                <span class="font-semibold">Tambah Catatan</span>
                            </div>
                        </a>
                        <a href="{{ route('catatan.index') }}" class="group bg-gradient-to-r from-emerald-600 to-teal-700 text-white p-4 rounded-xl hover:shadow-2xl hover:shadow-emerald-500/25 transition-all duration-300 hover:-translate-y-1 border border-emerald-500/30">
                            <div class="flex items-center">
                                <svg class="w-6 h-6 mr-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                                <span class="font-semibold">Lihat Semua</span>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Recent Activity Card -->
                <div class="bg-gray-800/60 backdrop-blur-sm p-6 rounded-2xl shadow-2xl border border-gray-700/50">
                    <h4 class="text-xl font-bold text-white mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Aktivitas Terbaru
                    </h4>
                    @if($totalCatatan > 0)
                        <div class="space-y-3">
                            <div class="flex items-center p-3 bg-gray-700/50 rounded-lg border border-gray-600/50">
                                <div class="w-2 h-2 bg-emerald-400 rounded-full mr-3"></div>
                                <div class="flex-1">
                                    <p class="text-sm text-gray-300">Anda memiliki {{ $totalCatatan }} catatan perjalanan</p>
                                    <p class="text-xs text-gray-500">Data tersimpan</p>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-6">
                            <svg class="w-12 h-12 text-gray-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                            <p class="text-gray-400">Belum ada aktivitas</p>
                            <p class="text-sm text-gray-500">Mulai dengan menambah catatan perjalanan pertama</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Tips Section -->
            <div class="bg-gradient-to-r from-gray-700 via-gray-800 to-gray-900 p-1 rounded-2xl shadow-2xl border border-gray-600/50">
                <div class="bg-gray-800/90 p-6 rounded-2xl border border-gray-700/50">
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-gradient-to-br from-cyan-600 to-purple-700 rounded-xl flex items-center justify-center shadow-2xl border border-cyan-500/30">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="flex-1">
                            <h4 class="text-lg font-bold text-white mb-2 flex items-center">
                                <span class="mr-2">🌙</span>
                                Tips untuk Dashboard Dark Mode
                            </h4>
                            <ul class="space-y-2 text-sm text-gray-300">
                                <li class="flex items-center">
                                    <span class="w-1.5 h-1.5 bg-cyan-400 rounded-full mr-2"></span>
                                    Mode gelap memberikan pengalaman visual yang lebih nyaman di malam hari
                                </li>
                                <li class="flex items-center">
                                    <span class="w-1.5 h-1.5 bg-purple-400 rounded-full mr-2"></span>
                                    Warna accent yang cerah memberikan kontras yang baik pada tema gelap
                                </li>
                                <li class="flex items-center">
                                    <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full mr-2"></span>
                                    Dashboard tetap responsif dan mudah dibaca dalam mode gelap
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>