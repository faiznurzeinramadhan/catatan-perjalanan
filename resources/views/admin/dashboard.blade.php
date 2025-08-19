<x-app-layout>
    <x-slot name="header">
        <div class="bg-gradient-to-r from-slate-900 via-violet-900 to-slate-900 -m-6 p-6">
            <h2 class="font-bold text-2xl text-transparent bg-clip-text bg-gradient-to-r from-violet-400 to-purple-400">
                👑 {{ __('Dashboard Admin') }}
            </h2>
            <p class="text-slate-300 mt-2">Kelola dan pantau seluruh aktivitas sistem</p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gradient-to-br from-slate-950 via-violet-950/20 to-slate-950 py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Welcome Section -->
            <div class="relative backdrop-blur-xl bg-white/[0.02] border border-white/[0.08] rounded-3xl shadow-2xl overflow-hidden mb-8">
                <div class="absolute inset-0 overflow-hidden">
                    <div class="absolute -top-20 -right-20 w-60 h-60 bg-violet-500/10 rounded-full blur-3xl animate-pulse"></div>
                    <div class="absolute -bottom-20 -left-20 w-60 h-60 bg-purple-500/10 rounded-full blur-3xl animate-pulse delay-1000"></div>
                </div>
                
                <div class="relative p-8">
                    <div class="flex items-center gap-6">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-violet-500/20 to-purple-500/20 rounded-2xl">
                            <span class="text-3xl">🚀</span>
                        </div>
                        <div>
                            <h3 class="text-3xl font-bold text-white mb-2">Selamat datang, Admin!</h3>
                            <p class="text-slate-400 text-lg">Pantau dan kelola seluruh data perjalanan pengguna dari satu tempat</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Total Catatan Card -->
                <div class="group relative backdrop-blur-xl bg-white/[0.02] border border-white/[0.08] rounded-2xl shadow-xl overflow-hidden hover:scale-[1.02] transition-all duration-300">
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-500/10 via-transparent to-cyan-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="absolute top-0 right-0 w-32 h-32 bg-blue-500/5 rounded-full blur-2xl"></div>
                    
                    <div class="relative p-8">
                        <div class="flex items-start justify-between mb-6">
                            <div class="p-4 bg-gradient-to-br from-blue-500/20 to-cyan-500/20 rounded-2xl">
                                <span class="text-3xl">📚</span>
                            </div>
                            <div class="flex items-center gap-2 text-blue-400 text-sm font-medium">
                                <span class="w-2 h-2 bg-blue-400 rounded-full animate-pulse"></span>
                                AKTIF
                            </div>
                        </div>
                        
                        <h4 class="text-lg font-semibold text-slate-300 mb-2">Total Catatan</h4>
                        <p class="text-4xl font-bold bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent mb-2">
                            {{ $totalCatatan }}
                        </p>
                        <p class="text-slate-500 text-sm">Semua catatan perjalanan</p>
                    </div>
                    
                    <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-blue-500 to-cyan-500 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300"></div>
                </div>
                
                <!-- Total Pengguna Card -->
                <div class="group relative backdrop-blur-xl bg-white/[0.02] border border-white/[0.08] rounded-2xl shadow-xl overflow-hidden hover:scale-[1.02] transition-all duration-300">
                    <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/10 via-transparent to-green-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-500/5 rounded-full blur-2xl"></div>
                    
                    <div class="relative p-8">
                        <div class="flex items-start justify-between mb-6">
                            <div class="p-4 bg-gradient-to-br from-emerald-500/20 to-green-500/20 rounded-2xl">
                                <span class="text-3xl">👥</span>
                            </div>
                            <div class="flex items-center gap-2 text-emerald-400 text-sm font-medium">
                                <span class="w-2 h-2 bg-emerald-400 rounded-full animate-pulse"></span>
                                ONLINE
                            </div>
                        </div>
                        
                        <h4 class="text-lg font-semibold text-slate-300 mb-2">Total Pengguna</h4>
                        <p class="text-4xl font-bold bg-gradient-to-r from-emerald-400 to-green-400 bg-clip-text text-transparent mb-2">
                            {{ $totalUser }}
                        </p>
                        <p class="text-slate-500 text-sm">Pengguna terdaftar</p>
                    </div>
                    
                    <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-emerald-500 to-green-500 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300"></div>
                </div>

                <!-- Catatan Terbaru Card -->
                <div class="group relative backdrop-blur-xl bg-white/[0.02] border border-white/[0.08] rounded-2xl shadow-xl overflow-hidden hover:scale-[1.02] transition-all duration-300 md:col-span-2 lg:col-span-1">
                    <div class="absolute inset-0 bg-gradient-to-br from-amber-500/10 via-transparent to-orange-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="absolute top-0 right-0 w-32 h-32 bg-amber-500/5 rounded-full blur-2xl"></div>
                    
                    <div class="relative p-8">
                        <div class="flex items-start justify-between mb-6">
                            <div class="p-4 bg-gradient-to-br from-amber-500/20 to-orange-500/20 rounded-2xl">
                                <span class="text-3xl">⭐</span>
                            </div>
                            <div class="flex items-center gap-2 text-amber-400 text-sm font-medium">
                                <span class="w-2 h-2 bg-amber-400 rounded-full animate-pulse"></span>
                                TERBARU
                            </div>
                        </div>
                        
                        <h4 class="text-lg font-semibold text-slate-300 mb-2">Catatan Terbaru</h4>
                        <div class="min-h-[3rem] flex items-center">
                            @if($catatanTerbaru)
                                <p class="text-2xl font-bold bg-gradient-to-r from-amber-400 to-orange-400 bg-clip-text text-transparent mb-2 truncate">
                                    {{ $catatanTerbaru->nama }}
                                </p>
                            @else
                                <p class="text-2xl font-bold text-slate-500 mb-2">
                                    Belum ada
                                </p>
                            @endif
                        </div>
                        <p class="text-slate-500 text-sm">
                            @if($catatanTerbaru)
                                Ke {{ $catatanTerbaru->tujuan }}
                            @else
                                Tidak ada catatan
                            @endif
                        </p>
                    </div>
                    
                    <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-amber-500 to-orange-500 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300"></div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="mt-8">
                <div class="relative backdrop-blur-xl bg-white/[0.02] border border-white/[0.08] rounded-2xl shadow-xl overflow-hidden">
                    <div class="p-8">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="p-3 bg-gradient-to-br from-purple-500/20 to-pink-500/20 rounded-xl">
                                <span class="text-2xl">⚡</span>
                            </div>
                            <h4 class="text-xl font-semibold text-white">Aksi Cepat</h4>
                        </div>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                            <a href="#" class="group flex items-center gap-3 p-4 bg-slate-800/50 hover:bg-slate-700/50 border border-slate-700/50 hover:border-slate-600/50 rounded-xl transition-all duration-300 hover:scale-105">
                                <span class="text-xl">📋</span>
                                <span class="text-slate-300 group-hover:text-white font-medium">Lihat Semua Catatan</span>
                            </a>
                            
                            <a href="#" class="group flex items-center gap-3 p-4 bg-slate-800/50 hover:bg-slate-700/50 border border-slate-700/50 hover:border-slate-600/50 rounded-xl transition-all duration-300 hover:scale-105">
                                <span class="text-xl">👤</span>
                                <span class="text-slate-300 group-hover:text-white font-medium">Kelola Pengguna</span>
                            </a>
                            
                            <a href="#" class="group flex items-center gap-3 p-4 bg-slate-800/50 hover:bg-slate-700/50 border border-slate-700/50 hover:border-slate-600/50 rounded-xl transition-all duration-300 hover:scale-105">
                                <span class="text-xl">📊</span>
                                <span class="text-slate-300 group-hover:text-white font-medium">Laporan</span>
                            </a>
                            
                            <a href="#" class="group flex items-center gap-3 p-4 bg-slate-800/50 hover:bg-slate-700/50 border border-slate-700/50 hover:border-slate-600/50 rounded-xl transition-all duration-300 hover:scale-105">
                                <span class="text-xl">⚙️</span>
                                <span class="text-slate-300 group-hover:text-white font-medium">Pengaturan</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>