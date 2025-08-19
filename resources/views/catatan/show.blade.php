<x-app-layout>
    <x-slot name="header">
        <div class="bg-gradient-to-r from-purple-900 via-blue-900 to-indigo-900 p-6 rounded-lg shadow-2xl">
            <h2 class="font-bold text-2xl text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-purple-400 leading-tight animate-pulse">
                ✨ Detail Catatan Perjalanan
            </h2>
        </div>
    </x-slot>

    <div class="py-12 min-h-screen bg-gradient-to-br from-gray-900 via-slate-800 to-gray-900">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Main Card with Glassmorphism Effect -->
            <div class="bg-black/30 backdrop-blur-xl border border-blue-500/20 overflow-hidden shadow-2xl sm:rounded-2xl hover:shadow-blue-500/20 transition-all duration-500 hover:scale-[1.01]">
                <!-- Subtle Border Glow -->
                <div class="absolute inset-0 bg-gradient-to-r from-blue-600/20 via-purple-600/20 to-blue-600/20 rounded-2xl blur opacity-20 animate-pulse"></div>
                
                <div class="relative p-8 text-white">
                    <!-- Header with Icon -->
                    <div class="flex items-center mb-8">
                        <div class="w-12 h-12 bg-gradient-to-r from-blue-600/80 to-purple-600/80 rounded-full flex items-center justify-center mr-4 hover:animate-pulse">
                            <svg class="w-6 h-6 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-blue-300 to-purple-300">
                            Informasi Perjalanan
                        </h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Nama Card -->
                        <div class="bg-gradient-to-br from-gray-800/40 to-slate-800/40 p-6 rounded-xl border border-gray-600/20 hover:border-gray-500/50 transition-all duration-300 group">
                            <div class="flex items-center mb-3">
                                <div class="w-8 h-8 bg-gradient-to-r from-gray-600 to-slate-600 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform">
                                    <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <label class="block text-sm font-semibold text-gray-400 uppercase tracking-wider">Nama</label>
                            </div>
                            <p class="text-lg font-medium text-white group-hover:text-gray-200 transition-colors">{{ $catatan->nama }}</p>
                        </div>

                        <!-- Asal Card -->
                        <div class="bg-gradient-to-br from-gray-800/40 to-slate-800/40 p-6 rounded-xl border border-gray-600/20 hover:border-gray-500/50 transition-all duration-300 group">
                            <div class="flex items-center mb-3">
                                <div class="w-8 h-8 bg-gradient-to-r from-gray-600 to-slate-600 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform">
                                    <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                    </svg>
                                </div>
                                <label class="block text-sm font-semibold text-gray-400 uppercase tracking-wider">Asal</label>
                            </div>
                            <p class="text-lg font-medium text-white group-hover:text-gray-200 transition-colors">{{ $catatan->asal }}</p>
                        </div>

                        <!-- Tanggal Card -->
                        <div class="bg-gradient-to-br from-gray-800/40 to-slate-800/40 p-6 rounded-xl border border-gray-600/20 hover:border-gray-500/50 transition-all duration-300 group">
                            <div class="flex items-center mb-3">
                                <div class="w-8 h-8 bg-gradient-to-r from-gray-600 to-slate-600 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform">
                                    <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <label class="block text-sm font-semibold text-gray-400 uppercase tracking-wider">Tanggal</label>
                            </div>
                            <p class="text-lg font-medium text-white group-hover:text-gray-200 transition-colors">{{ $catatan->tanggal }}</p>
                        </div>

                        <!-- Tujuan Card -->
                        <div class="bg-gradient-to-br from-gray-800/40 to-slate-800/40 p-6 rounded-xl border border-gray-600/20 hover:border-gray-500/50 transition-all duration-300 group">
                            <div class="flex items-center mb-3">
                                <div class="w-8 h-8 bg-gradient-to-r from-gray-600 to-slate-600 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform">
                                    <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                </div>
                                <label class="block text-sm font-semibold text-gray-400 uppercase tracking-wider">Tujuan</label>
                            </div>
                            <p class="text-lg font-medium text-white group-hover:text-gray-200 transition-colors">{{ $catatan->tujuan }}</p>
                        </div>
                    </div>

                    <!-- Catatan Section -->
                    <div class="mt-8 bg-gradient-to-br from-gray-800/50 to-indigo-900/30 p-6 rounded-xl border border-indigo-500/20 hover:border-indigo-400/40 transition-all duration-300">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 bg-gradient-to-r from-indigo-600/70 to-blue-600/70 rounded-xl flex items-center justify-center mr-4 hover:animate-pulse">
                                <svg class="w-5 h-5 text-indigo-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </div>
                            <label class="block text-lg font-bold text-transparent bg-clip-text bg-gradient-to-r from-indigo-300 to-blue-300 uppercase tracking-wider">Catatan Perjalanan</label>
                        </div>
                        <div class="bg-black/30 p-4 rounded-lg border-l-4 border-indigo-500/60">
                            <p class="text-gray-100 leading-relaxed text-base">{{ $catatan->catatan }}</p>
                        </div>
                    </div>

                    <!-- Back Button with Subtle Effect -->
                    <div class="mt-10 flex justify-center">
                        <a href="{{ route('dashboard') }}" 
                           class="group relative inline-flex items-center px-8 py-4 bg-gradient-to-r from-blue-700/80 to-purple-700/80 hover:from-blue-600/90 hover:to-purple-600/90 border border-blue-500/30 rounded-xl font-bold text-sm text-white uppercase tracking-wider shadow-lg hover:shadow-blue-500/30 focus:outline-none focus:ring-4 focus:ring-blue-500/30 transition-all duration-300 transform hover:scale-105">
                            <svg class="relative w-5 h-5 mr-2 group-hover:animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            <span class="relative">Kembali ke Dashboard</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Subtle Floating Particles Animation -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden">
        <div class="absolute top-1/4 left-1/4 w-1.5 h-1.5 bg-blue-400/30 rounded-full animate-ping"></div>
        <div class="absolute top-3/4 right-1/4 w-1 h-1 bg-purple-400/20 rounded-full animate-pulse"></div>
        <div class="absolute bottom-1/4 left-1/3 w-1.5 h-1.5 bg-indigo-400/25 rounded-full animate-bounce"></div>
        <div class="absolute top-1/2 right-1/3 w-1 h-1 bg-violet-400/20 rounded-full animate-ping"></div>
        <div class="absolute top-20 left-2/3 w-1 h-1 bg-blue-300/15 rounded-full animate-pulse"></div>
        <div class="absolute bottom-20 right-2/3 w-0.5 h-0.5 bg-purple-300/20 rounded-full animate-ping"></div>
    </div>
</x-app-layout>