<x-app-layout>
    <x-slot name="header">
        <div class="bg-gradient-to-br from-gray-900 via-gray-800 to-black border-b border-gray-700/50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                <div class="flex items-center justify-between">
                    <h2 class="font-bold text-2xl text-white leading-tight flex items-center">
                        <div class="w-8 h-8 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-lg flex items-center justify-center mr-3 shadow-lg shadow-emerald-500/20">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <span class="bg-gradient-to-r from-emerald-400 to-teal-500 bg-clip-text text-transparent">
                            Catatan Perjalanan
                        </span>
                    </h2>
                    <div class="flex items-center space-x-3">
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
            <!-- Header Actions -->
            <div class="bg-gray-800/60 backdrop-blur-sm overflow-hidden shadow-2xl sm:rounded-2xl mb-6 border border-gray-700/50">
                <div class="p-6">
                    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center space-y-4 lg:space-y-0">
                        <div>
                            <h3 class="text-2xl font-bold text-white mb-2">Kelola Perjalanan Anda</h3>
                            <p class="text-gray-400">Lihat, tambah, dan kelola semua catatan perjalanan Anda</p>
                        </div>
                        <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-3">
                            <a href="{{ route('catatan.create') }}" 
                               class="group inline-flex items-center px-6 py-3 bg-gradient-to-r from-emerald-600 to-teal-600 border border-emerald-500/30 rounded-xl font-semibold text-sm text-white hover:shadow-2xl hover:shadow-emerald-500/25 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 transition-all duration-300 hover:-translate-y-0.5">
                                <svg class="w-5 h-5 mr-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Tambah Catatan Baru
                            </a>
                            <a href="{{ route('catatan.download-pdf') }}" 
                               class="group inline-flex items-center px-6 py-3 bg-gradient-to-r from-red-600 to-pink-600 border border-red-500/30 rounded-xl font-semibold text-sm text-white hover:shadow-2xl hover:shadow-red-500/25 focus:outline-none focus:ring-2 focus:ring-red-500/50 transition-all duration-300 hover:-translate-y-0.5">
                                <svg class="w-5 h-5 mr-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                Download PDF
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table Card -->
            <div class="bg-gray-800/60 backdrop-blur-sm overflow-hidden shadow-2xl sm:rounded-2xl border border-gray-700/50">
                <div class="p-6">
                    @if($catatan->count() > 0)
                        <!-- Header Row -->
                        <div class="grid grid-cols-12 gap-4 mb-4 px-4 py-2 border-b border-gray-700/30">
                            <div class="col-span-2 text-xs font-semibold text-gray-400 uppercase tracking-wider flex items-center">
                                <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                Nama
                            </div>
                            <div class="col-span-2 text-xs font-semibold text-gray-400 uppercase tracking-wider flex items-center">
                                <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                </svg>
                                Asal
                            </div>
                            <div class="col-span-2 text-xs font-semibold text-gray-400 uppercase tracking-wider flex items-center">
                                <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a1 1 0 012 0v4m0 0V3a1 1 0 012 0v4m0 0h4m-6 0h-4m0 0v12a2 2 0 002 2h8a2 2 0 002-2V7"></path>
                                </svg>
                                Tanggal
                            </div>
                            <div class="col-span-2 text-xs font-semibold text-gray-400 uppercase tracking-wider flex items-center">
                                <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7"></path>
                                </svg>
                                Tujuan
                            </div>
                            <div class="col-span-2 text-xs font-semibold text-gray-400 uppercase tracking-wider flex items-center">
                                <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                                </svg>
                                Status
                            </div>
                            <div class="col-span-2 text-xs font-semibold text-gray-400 uppercase tracking-wider flex items-center">
                                <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01"></path>
                                </svg>
                                Aksi
                            </div>
                        </div>

                        <!-- Data Cards -->
                        <div class="space-y-3">
                            @foreach($catatan as $item)
                            <div class="bg-gray-800/40 rounded-xl p-4 border border-gray-700/30 hover:bg-gray-800/60 transition-all duration-200">
                                <div class="grid grid-cols-12 gap-4 items-center">
                                    <!-- Avatar & Name -->
                                    <div class="col-span-2 flex items-center">
                                        <div class="h-10 w-10 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center text-white text-sm font-bold mr-3 shadow-lg">
                                            {{ strtoupper(substr($item->nama, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="text-sm font-medium text-white">{{ $item->nama }}</div>
                                        </div>
                                    </div>

                                    <!-- Asal -->
                                    <div class="col-span-2 flex items-center">
                                        <div class="px-3 py-1 bg-blue-500/20 rounded-lg border border-blue-500/30">
                                            <span class="text-blue-300 text-sm">{{ $item->asal }}</span>
                                        </div>
                                    </div>

                                    <!-- Tanggal -->
                                    <div class="col-span-2 flex items-center">
                                        <div class="px-3 py-1 bg-purple-500/20 rounded-lg border border-purple-500/30">
                                            <span class="text-purple-300 text-sm font-mono">
                                                {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Tujuan -->
                                    <div class="col-span-2 flex items-center">
                                        <div class="px-3 py-1 bg-orange-500/20 rounded-lg border border-orange-500/30">
                                            <span class="text-orange-300 text-sm">{{ $item->tujuan }}</span>
                                        </div>
                                    </div>

                                    <!-- STATUS SECTION -->
                                    <div class="col-span-2 flex items-center">
                                        @if(Auth::user()->role === 'admin' && $item->status === 'pending')
                                            <!-- Admin Action Buttons for Pending Items -->
                                            <div class="flex items-center space-x-2">
                                                <form action="{{ route('admin.catatan.approve', ['catatan' => $item->id, 'status' => 'diterima']) }}" method="POST" class="inline-block">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" 
                                                            class="inline-flex items-center px-2 py-1 bg-green-500/20 text-green-300 text-xs font-medium rounded-lg hover:bg-green-500/30 border border-green-500/30 transition-all duration-200 hover:scale-105"
                                                            title="Setujui permohonan">
                                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                        </svg>
                                                        Setuju
                                                    </button>
                                                </form>
                                                <form action="{{ route('admin.catatan.approve', ['catatan' => $item->id, 'status' => 'ditolak']) }}" method="POST" class="inline-block">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" 
                                                            class="inline-flex items-center px-2 py-1 bg-red-500/20 text-red-300 text-xs font-medium rounded-lg hover:bg-red-500/30 border border-red-500/30 transition-all duration-200 hover:scale-105"
                                                            title="Tolak permohonan"
                                                            onclick="return confirm('Apakah Anda yakin ingin menolak permohonan ini?');">
                                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                        </svg>
                                                        Tolak
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <!-- Status Badges for Users and Admin (non-pending items) -->
                                            @if($item->status === 'pending')
                                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium bg-yellow-500/20 text-yellow-300 border border-yellow-500/30">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                    Pending
                                                </span>
                                            @elseif($item->status === 'diterima')
                                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium bg-green-500/20 text-green-300 border border-green-500/30">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                    </svg>
                                                    Diterima
                                                </span>
                                            @else
                                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium bg-red-500/20 text-red-300 border border-red-500/30">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                    </svg>
                                                    Ditolak
                                                </span>
                                            @endif
                                        @endif
                                    </div>

                                    <!-- ACTION BUTTONS SECTION -->
                                    <div class="col-span-2 flex items-center justify-end space-x-2">
                                        <!-- Detail Button - Always visible -->
                                        <a href="{{ route('catatan.show', $item->id) }}" 
                                            class="inline-flex items-center px-3 py-1.5 bg-blue-500/20 text-blue-300 text-xs font-medium rounded-lg hover:bg-blue-500/30 border border-blue-500/30 transition-all duration-200 hover:scale-105"
                                            title="Detail">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                        </a>

                                        <!-- Edit & Delete Buttons - Only for Users -->
                                        @if(Auth::user()->role !== 'admin')
                                            <a href="{{ route('catatan.edit', $item->id) }}" 
                                                class="inline-flex items-center px-3 py-1.5 bg-yellow-500/20 text-yellow-300 text-xs font-medium rounded-lg hover:bg-yellow-500/30 border border-yellow-500/30 transition-all duration-200 hover:scale-105"
                                                title="Edit">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                            </a>
                                            <form action="{{ route('catatan.destroy', $item->id) }}" method="POST" class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="inline-flex items-center px-3 py-1.5 bg-red-500/20 text-red-300 text-xs font-medium rounded-lg hover:bg-red-500/30 border border-red-500/30 transition-all duration-200 hover:scale-105"
                                                        title="Hapus"
                                                        onclick="return confirm('Apakah Anda yakin ingin menghapus catatan ini?');">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                    </svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>

                                <!-- Catatan Section (Expandable) -->
                                @if($item->catatan)
                                <div class="mt-3 pt-3 border-t border-gray-700/30">
                                    <div class="flex items-start space-x-2">
                                        <svg class="w-4 h-4 text-gray-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        <div class="text-sm text-gray-300 leading-relaxed">{{ $item->catatan }}</div>
                                    </div>
                                </div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    @else
                        <!-- Empty State -->
                        <div class="text-center py-16">
                            <div class="w-24 h-24 bg-gray-700/50 rounded-2xl flex items-center justify-center mx-auto mb-6">
                                <svg class="w-12 h-12 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-300 mb-2">Belum Ada Catatan Perjalanan</h3>
                            <p class="text-gray-500 mb-6">Mulai dokumentasikan perjalanan Anda dengan membuat catatan pertama</p>
                            <a href="{{ route('catatan.create') }}" 
                               class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-emerald-600 to-teal-600 border border-emerald-500/30 rounded-xl font-semibold text-sm text-white hover:shadow-2xl hover:shadow-emerald-500/25 transition-all duration-300">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Buat Catatan Pertama
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>