<x-app-layout>
    <x-slot name="header">
        <div class="bg-gradient-to-r from-slate-900 via-indigo-900 to-slate-900 -m-6 p-6">
            <h2 class="font-bold text-2xl text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-cyan-400">
                👥 {{ __('Kelola Pengguna') }}
            </h2>
            <p class="text-slate-300 mt-2">Manage dan monitor semua pengguna sistem</p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gradient-to-br from-slate-950 via-slate-900/60 to-slate-950 py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="relative backdrop-blur-xl bg-white/[0.03] border border-white/[0.1] rounded-3xl shadow-2xl overflow-hidden">
                <!-- Animated Background -->
                <div class="absolute inset-0 overflow-hidden">
                    <div class="absolute -top-40 -right-32 w-80 h-80 bg-indigo-500/[0.05] rounded-full blur-3xl animate-pulse"></div>
                    <div class="absolute -bottom-40 -left-32 w-80 h-80 bg-cyan-500/[0.05] rounded-full blur-3xl animate-pulse delay-1000"></div>
                    <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-purple-500/[0.03] rounded-full blur-3xl animate-pulse delay-500"></div>
                </div>
                
                <div class="relative p-8">
                    <!-- Header Section -->
                    <div class="flex items-center gap-6 mb-8">
                        <div class="p-4 bg-gradient-to-br from-indigo-500/20 to-cyan-500/20 rounded-2xl">
                            <span class="text-3xl">👨‍💼</span>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-white">User Management</h3>
                            <p class="text-slate-400">Kelola akses dan data pengguna sistem</p>
                        </div>
                    </div>

                    <!-- Stats Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                        <div class="bg-gradient-to-br from-blue-500/10 to-blue-600/5 border border-blue-500/20 rounded-xl p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-blue-300 text-sm font-medium">Total Users</p>
                                    <p class="text-blue-100 text-2xl font-bold">{{ $users->count() }}</p>
                                </div>
                                <div class="p-3 bg-blue-500/20 rounded-lg">
                                    <span class="text-xl">👥</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-gradient-to-br from-emerald-500/10 to-emerald-600/5 border border-emerald-500/20 rounded-xl p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-emerald-300 text-sm font-medium">Regular Users</p>
                                    <p class="text-emerald-100 text-2xl font-bold">{{ $users->where('role', 'user')->count() }}</p>
                                </div>
                                <div class="p-3 bg-emerald-500/20 rounded-lg">
                                    <span class="text-xl">👤</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-gradient-to-br from-purple-500/10 to-purple-600/5 border border-purple-500/20 rounded-xl p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-purple-300 text-sm font-medium">Admins</p>
                                    <p class="text-purple-100 text-2xl font-bold">{{ $users->where('role', 'admin')->count() }}</p>
                                </div>
                                <div class="p-3 bg-purple-500/20 rounded-lg">
                                    <span class="text-xl">👑</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Data Table -->
                    <div class="relative backdrop-blur-sm bg-white/[0.02] border border-white/[0.08] rounded-2xl overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="min-w-full">
                                <thead>
                                    <tr class="bg-slate-800/40 border-b border-slate-700/60">
                                        <th scope="col" class="px-6 py-5 text-left text-xs font-bold text-slate-300 uppercase tracking-wider">
                                            <div class="flex items-center gap-2">
                                                <span class="text-slate-400">#️⃣</span>
                                                ID
                                            </div>
                                        </th>
                                        <th scope="col" class="px-6 py-5 text-left text-xs font-bold text-slate-300 uppercase tracking-wider">
                                            <div class="flex items-center gap-2">
                                                <span class="text-blue-400">👤</span>
                                                Nama
                                            </div>
                                        </th>
                                        <th scope="col" class="px-6 py-5 text-left text-xs font-bold text-slate-300 uppercase tracking-wider">
                                            <div class="flex items-center gap-2">
                                                <span class="text-green-400">📧</span>
                                                Email
                                            </div>
                                        </th>
                                        <th scope="col" class="px-6 py-5 text-left text-xs font-bold text-slate-300 uppercase tracking-wider">
                                            <div class="flex items-center gap-2">
                                                <span class="text-purple-400">🎭</span>
                                                Role
                                            </div>
                                        </th>
                                        <th scope="col" class="px-6 py-5 text-left text-xs font-bold text-slate-300 uppercase tracking-wider">
                                            <div class="flex items-center gap-2">
                                                <span class="text-rose-400">⚡</span>
                                                Aksi
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-700/40">
                                    @foreach($users as $user)
                                        <tr class="group hover:bg-slate-900/20 transition-colors duration-200">
                                            <td class="px-6 py-6 whitespace-nowrap">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-8 h-8 bg-gradient-to-br from-slate-500/20 to-gray-500/20 rounded-lg flex items-center justify-center">
                                                        <span class="text-xs font-mono text-slate-300">{{ $user->id }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-6 whitespace-nowrap">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500/20 to-cyan-500/20 rounded-full flex items-center justify-center">
                                                        <span class="text-lg font-semibold text-blue-300">
                                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <div class="text-sm font-medium text-slate-300 group-hover:text-white transition-colors">
                                                            {{ $user->name }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-6 whitespace-nowrap">
                                                <div class="flex items-center gap-2">
                                                    <span class="w-2 h-2 bg-green-400 rounded-full"></span>
                                                    <span class="text-sm text-slate-400 group-hover:text-slate-300 transition-colors">
                                                        {{ $user->email }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="px-6 py-6 whitespace-nowrap">
                                                @if($user->role === 'admin')
                                                    <span class="inline-flex items-center gap-2 px-3 py-1 bg-gradient-to-r from-purple-500/20 to-pink-500/20 border border-purple-500/30 rounded-lg text-sm font-semibold text-purple-300">
                                                        <span class="w-2 h-2 bg-purple-400 rounded-full animate-pulse"></span>
                                                        <span class="text-xs">👑</span>
                                                        Admin
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-2 px-3 py-1 bg-gradient-to-r from-blue-500/20 to-cyan-500/20 border border-blue-500/30 rounded-lg text-sm font-semibold text-blue-300">
                                                        <span class="w-2 h-2 bg-blue-400 rounded-full"></span>
                                                        <span class="text-xs">👤</span>
                                                        User
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-6 whitespace-nowrap">
                                                @if($user->role != 'admin')
                                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?');" class="inline-block">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" 
                                                                class="group/btn relative overflow-hidden bg-red-600/20 hover:bg-red-500/30 border border-red-500/30 hover:border-red-400/50 text-red-300 hover:text-red-200 px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200">
                                                            <div class="relative flex items-center gap-2">
                                                                <span class="text-base">🗑️</span>
                                                                <span>Hapus</span>
                                                            </div>
                                                        </button>
                                                    </form>
                                                @else
                                                    <div class="flex items-center gap-2 px-4 py-2 bg-slate-700/30 border border-slate-600/30 rounded-lg">
                                                        <span class="text-base">🛡️</span>
                                                        <span class="text-sm text-slate-400 font-medium">Protected</span>
                                                    </div>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Empty State (if no users) -->
                    @if($users->count() === 0)
                    <div class="text-center py-16">
                        <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-slate-600/20 to-gray-600/20 rounded-2xl mb-6">
                            <span class="text-4xl">👥</span>
                        </div>
                        <h3 class="text-xl font-semibold text-slate-300 mb-2">Belum Ada Pengguna</h3>
                        <p class="text-slate-500">Tidak ada pengguna yang terdaftar dalam sistem.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>