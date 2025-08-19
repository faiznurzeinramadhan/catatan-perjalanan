<x-app-layout>
    <x-slot name="header">
        <div class="bg-gradient-to-r from-slate-900 via-purple-900 to-slate-900 -m-6 p-6">
            <h2 class="font-bold text-2xl text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-400">
                ✈️ Tambah Catatan Perjalanan
            </h2>
            <p class="text-slate-300 mt-2">Dokumentasikan momen berharga perjalanan Anda</p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gradient-to-br from-slate-950 via-purple-950/20 to-slate-950 py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Glassmorphism Card -->
            <div class="relative backdrop-blur-xl bg-white/[0.02] border border-white/[0.08] rounded-3xl shadow-2xl overflow-hidden">
                <!-- Animated Background Elements -->
                <div class="absolute inset-0 overflow-hidden">
                    <div class="absolute -top-40 -right-32 w-80 h-80 bg-purple-500/10 rounded-full blur-3xl animate-pulse"></div>
                    <div class="absolute -bottom-40 -left-32 w-80 h-80 bg-blue-500/10 rounded-full blur-3xl animate-pulse delay-1000"></div>
                </div>
                
                <div class="relative p-8 lg:p-12">
                    <!-- Header Section -->
                    <div class="text-center mb-12">
                        <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-r from-purple-500/20 to-pink-500/20 rounded-2xl mb-6">
                            <span class="text-4xl">🌍</span>
                        </div>
                        <h3 class="text-3xl font-bold text-white mb-3">Ceritakan Perjalanan Anda</h3>
                        <p class="text-slate-400 text-lg">Setiap perjalanan adalah cerita yang layak diabadikan</p>
                    </div>
                    
                    <form action="{{ route('catatan.store') }}" method="POST" class="space-y-8">
                        @csrf
                        
                        <!-- Grid Layout for Better Organization -->
                        <div class="grid md:grid-cols-2 gap-6">
                            <!-- Nama Field -->
                            <div class="space-y-3">
                                <x-input-label for="nama" class="text-slate-300 font-semibold text-sm uppercase tracking-wider flex items-center gap-2">
                                    <span class="text-purple-400">👤</span> Nama Lengkap
                                </x-input-label>
                                <div class="relative group">
                                    <x-text-input id="nama" 
                                        class="w-full bg-slate-900/50 border border-slate-700/50 text-white placeholder-slate-500 rounded-xl px-4 py-4 focus:border-purple-500 focus:ring-2 focus:ring-purple-500/20 transition-all duration-300 group-hover:border-slate-600" 
                                        type="text" 
                                        name="nama" 
                                        placeholder="pasi"
                                        required 
                                        autofocus />
                                    <div class="absolute inset-0 bg-gradient-to-r from-purple-500/5 to-transparent rounded-xl opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none"></div>
                                </div>
                            </div>
                            
                            <!-- Tanggal Field -->
                            <div class="space-y-3">
                                <x-input-label for="tanggal" class="text-slate-300 font-semibold text-sm uppercase tracking-wider flex items-center gap-2">
                                    <span class="text-blue-400">📅</span> Tanggal Perjalanan
                                </x-input-label>
                                <div class="relative group">
                                    <x-text-input id="tanggal" 
                                        class="w-full bg-slate-900/50 border border-slate-700/50 text-white rounded-xl px-4 py-4 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all duration-300 group-hover:border-slate-600" 
                                        type="date" 
                                        name="tanggal" 
                                        required />
                                    <div class="absolute inset-0 bg-gradient-to-r from-blue-500/5 to-transparent rounded-xl opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none"></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="grid md:grid-cols-2 gap-6">
                            <!-- Asal Field -->
                            <div class="space-y-3">
                                <x-input-label for="asal" class="text-slate-300 font-semibold text-sm uppercase tracking-wider flex items-center gap-2">
                                    <span class="text-green-400">🏠</span> Kota Asal
                                </x-input-label>
                                <div class="relative group">
                                    <x-text-input id="asal" 
                                        class="w-full bg-slate-900/50 border border-slate-700/50 text-white placeholder-slate-500 rounded-xl px-4 py-4 focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all duration-300 group-hover:border-slate-600" 
                                        type="text" 
                                        name="asal" 
                                        placeholder="Jakarta"
                                        required />
                                    <div class="absolute inset-0 bg-gradient-to-r from-green-500/5 to-transparent rounded-xl opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none"></div>
                                </div>
                            </div>
                            
                            <!-- Tujuan Field -->
                            <div class="space-y-3">
                                <x-input-label for="tujuan" class="text-slate-300 font-semibold text-sm uppercase tracking-wider flex items-center gap-2">
                                    <span class="text-orange-400">🎯</span> Destinasi Tujuan
                                </x-input-label>
                                <div class="relative group">
                                    <x-text-input id="tujuan" 
                                        class="w-full bg-slate-900/50 border border-slate-700/50 text-white placeholder-slate-500 rounded-xl px-4 py-4 focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 transition-all duration-300 group-hover:border-slate-600" 
                                        type="text" 
                                        name="tujuan" 
                                        placeholder="Bali"
                                        required />
                                    <div class="absolute inset-0 bg-gradient-to-r from-orange-500/5 to-transparent rounded-xl opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none"></div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Catatan Field - Full Width -->
                        <div class="space-y-3">
                            <x-input-label for="catatan" class="text-slate-300 font-semibold text-sm uppercase tracking-wider flex items-center gap-2">
                                <span class="text-pink-400">📝</span> Catatan & Pengalaman
                            </x-input-label>
                            <div class="relative group">
                                <textarea id="catatan" 
                                    name="catatan" 
                                    class="w-full bg-slate-900/50 border border-slate-700/50 text-white placeholder-slate-500 rounded-xl px-4 py-4 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/20 transition-all duration-300 resize-none group-hover:border-slate-600" 
                                    rows="6" 
                                    placeholder="Ceritakan pengalaman menakjubkan dari perjalanan Anda... Apa yang membuat momen ini spesial? Siapa yang Anda temui? Apa yang Anda pelajari?"
                                    required></textarea>
                                <div class="absolute inset-0 bg-gradient-to-r from-pink-500/5 to-transparent rounded-xl opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none"></div>
                            </div>
                        </div>
                        
                        <!-- Submit Button -->
                        <div class="pt-8">
                            <button type="submit" class="group relative w-full overflow-hidden bg-gradient-to-r from-purple-600 via-pink-600 to-blue-600 hover:from-purple-700 hover:via-pink-700 hover:to-blue-700 text-white font-bold py-4 px-8 rounded-xl shadow-2xl transition-all duration-300 transform hover:scale-[1.02] hover:shadow-purple-500/25">
                                <div class="absolute inset-0 bg-gradient-to-r from-white/0 via-white/5 to-white/0 transform translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-1000"></div>
                                <div class="relative flex items-center justify-center gap-3">
                                    <span class="text-xl">💾</span>
                                    <span class="text-lg font-semibold tracking-wide">Simpan Catatan Perjalanan</span>
                                </div>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>