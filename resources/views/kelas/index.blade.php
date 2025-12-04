<x-app-layout>
    <!-- Header -->
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Kelas
            </h2>
            <div class="flex items-center gap-2 text-sm text-gray-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                <span>Kelola data kelas akademik</span>
            </div>
        </div>
    </x-slot>

    <div class="py-4 px-4 sm:py-6 sm:px-6 lg:px-8 max-w-7xl mx-auto space-y-6">
        <!-- Welcome Section -->
        <div class="bg-gradient-to-br from-green-600 via-green-700 to-green-800 rounded-2xl p-6 sm:p-8 text-white shadow-xl relative overflow-hidden">
            <!-- Decorative Background Elements -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-green-500 rounded-full opacity-10 blur-3xl -mr-32 -mt-32"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-green-400 rounded-full opacity-10 blur-3xl -ml-24 -mb-24"></div>
            
            <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="flex-1">
                    <h1 class="text-2xl sm:text-3xl font-bold mb-2 flex items-center gap-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        Kelas Akademik
                    </h1>
                    <p class="text-green-100 text-sm sm:text-base">Kelola kelas untuk sistem akademik sekolah</p>
                </div>
                <div class="flex items-center gap-2 bg-white/10 backdrop-blur-sm rounded-xl px-4 py-3 border border-white/20">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    <div class="text-xs sm:text-sm">
                        <div class="opacity-75 text-xs">Total Data</div>
                        <div class="font-semibold">{{ $kelas->total() }} Kelas</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Card -->
        <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h2 class="text-lg font-semibold text-gray-800">Kelola Kelas</h2>
                    <p class="text-gray-600 text-sm mt-1">Tambahkan atau edit kelas akademik</p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('kelas.create') }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-green-600 to-green-700 text-white rounded-xl hover:from-green-700 hover:to-green-800 shadow-lg hover:shadow-xl transition-all duration-200 transform hover:-translate-y-0.5 font-medium">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Kelas
                    </a>
                </div>
            </div>
        </div>

        <!-- Search & Filter Section - GREEN THEME -->
        <div class="bg-white p-5 rounded-2xl shadow border border-gray-100">
            <form method="GET" action="{{ route('kelas.index') }}" class="space-y-4">
                <div class="flex flex-col lg:flex-row gap-4">
                    <!-- Search Input -->
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pencarian</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                            <input type="text" 
                                   name="search" 
                                   id="search"
                                   value="{{ request('search') }}"
                                   class="pl-10 pr-4 py-3 w-full border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200"
                                   placeholder="Cari nama kelas, level, atau jurusan...">
                        </div>
                    </div>

                    <!-- Level Filter -->
                    <div class="w-full lg:w-48">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Level Kelas</label>
                        <select name="level" 
                                id="level"
                                class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200">
                            <option value="">Semua Level</option>
                            <option value="X" {{ request('level') == 'X' ? 'selected' : '' }}>Kelas X</option>
                            <option value="XI" {{ request('level') == 'XI' ? 'selected' : '' }}>Kelas XI</option>
                            <option value="XII" {{ request('level') == 'XII' ? 'selected' : '' }}>Kelas XII</option>
                        </select>
                    </div>

                    <!-- Sort Filter -->
                    <div class="w-full lg:w-64">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Urutkan Berdasarkan</label>
                        <select name="sort" 
                                id="sort"
                                class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200">
                            <option value="nama_kelas" {{ request('sort') == 'nama_kelas' ? 'selected' : '' }}>Nama Kelas (A-Z)</option>
                            <option value="nama_kelas_desc" {{ request('sort') == 'nama_kelas_desc' ? 'selected' : '' }}>Nama Kelas (Z-A)</option>
                            <option value="level_kelas" {{ request('sort') == 'level_kelas' ? 'selected' : '' }}>Level Kelas (X, XI, XII)</option>
                            <option value="level_kelas_desc" {{ request('sort') == 'level_kelas_desc' ? 'selected' : '' }}>Level Kelas (XII, XI, X)</option>
                        </select>
                    </div>

                    <!-- Items Per Page -->
                    <div class="w-full lg:w-48">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Data per Halaman</label>
                        <select name="per_page" 
                                id="per_page"
                                class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200">
                            <option value="5" {{ request('per_page') == 5 ? 'selected' : '' }}>5 Data</option>
                            <option value="10" {{ request('per_page') == 10 ? 'selected' : (request('per_page') ? '' : 'selected') }}>10 Data</option>
                            <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25 Data</option>
                            <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 Data</option>
                            <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100 Data</option>
                        </select>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-3 pt-2">
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-gradient-to-r from-green-600 to-green-700 text-white rounded-xl hover:from-green-700 hover:to-green-800 shadow-lg hover:shadow-xl transition-all duration-200 font-medium">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        Terapkan Filter
                    </button>
                    
                    @if(request()->hasAny(['search', 'level', 'sort', 'per_page']))
                    <a href="{{ route('kelas.index') }}"
                       class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-all duration-200 font-medium border border-gray-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        Reset Filter
                    </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Notifikasi -->
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show" 
             x-transition:enter="transition ease-out duration-300" 
             x-transition:enter-start="opacity-0 transform scale-95" 
             x-transition:enter-end="opacity-100 transform scale-100" 
             x-transition:leave="transition ease-in duration-200" 
             x-transition:leave-start="opacity-100 transform scale-100" 
             x-transition:leave-end="opacity-0 transform scale-95">
            @if(session('success')) 
                <div class="mb-6 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-xl shadow-sm flex items-center gap-3">
                    <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-xl shadow-sm flex items-center gap-3">
                    <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="font-medium">{{ session('error') }}</span>
                </div>
            @endif
        </div>

        <!-- Table Section -->
        <div class="bg-white shadow-lg rounded-2xl overflow-hidden border border-gray-100"
            x-data="{ open: false, deleteId: null, deleteName: '' }">
            
            <!-- Table Header -->
            <div class="px-6 py-5 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-white">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Daftar Kelas
                    </h3>
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                            </svg>
                            Menampilkan {{ $kelas->firstItem() }} - {{ $kelas->lastItem() }} dari {{ $kelas->total() }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-4 font-bold text-left tracking-wider">Nama Kelas</th>
                            <th class="px-6 py-4 font-bold text-left tracking-wider">Level</th>
                            <th class="px-6 py-4 font-bold text-left tracking-wider">Jurusan</th>
                            <th class="px-6 py-4 font-bold text-right tracking-wider">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($kelas as $k)
                            <tr class="hover:bg-green-50/50 transition-colors duration-150 group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="p-2 rounded-lg bg-green-100 text-green-600 group-hover:bg-green-200 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                            </svg>
                                        </div>
                                        <div>
                                            <div class="font-medium text-gray-900">{{ $k->nama_kelas }}</div>
                                            <div class="text-xs text-gray-500">Kelas</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $levelColors = [
                                            'X' => 'bg-blue-100 text-blue-800',
                                            'XI' => 'bg-green-100 text-green-800',
                                            'XII' => 'bg-purple-100 text-purple-800'
                                        ];
                                        $color = $levelColors[$k->level_kelas] ?? 'bg-gray-100 text-gray-800';
                                    @endphp
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $color }}">
                                        {{ $k->level_kelas }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        @if($k->jurusan)
                                            <div class="p-1 rounded-md bg-purple-100">
                                                <svg class="w-3 h-3 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                                </svg>
                                            </div>
                                            <span class="text-sm text-gray-700">{{ $k->jurusan->nama_jurusan }}</span>
                                        @else
                                            <span class="text-sm text-gray-400">-</span>
                                        @endif
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex justify-end gap-2">
                                        <!-- EDIT -->
                                        <a href="{{ route('kelas.edit', $k->id) }}"
                                           class="inline-flex items-center gap-1 px-3 py-1.5 bg-green-50 text-green-700 rounded-lg hover:bg-green-100 transition-all duration-200 border border-green-200 hover:border-green-300 group/edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                            <span class="text-sm font-medium">Edit</span>
                                        </a>

                                        <!-- DELETE -->
                                        <button 
                                            type="button"
                                            @click="open = true; deleteId = {{ $k->id }}; deleteName = '{{ $k->nama_kelas }}'"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 bg-red-50 text-red-700 rounded-lg hover:bg-red-100 transition-all duration-200 border border-red-200 hover:border-red-300 group/delete"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            <span class="text-sm font-medium">Hapus</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center">
                                    <div class="flex flex-col items-center gap-3 text-gray-500">
                                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <p class="text-lg font-medium">
                                            @if(request()->hasAny(['search', 'level']))
                                                Tidak ditemukan data kelas dengan filter yang dipilih
                                            @else
                                                Tidak ada data kelas.
                                            @endif
                                        </p>
                                        <p class="text-sm text-gray-600">Mulai dengan menambahkan kelas pertama</p>
                                        <a href="{{ route('kelas.create') }}" 
                                           class="inline-flex items-center gap-2 px-4 py-2 mt-2 bg-gradient-to-r from-green-600 to-green-700 text-white rounded-lg hover:from-green-700 hover:to-green-800 transition-all duration-200 font-medium">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                            </svg>
                                            Tambah Kelas
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination - GREEN THEME -->
            @if($kelas->hasPages())
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div class="text-sm text-gray-600">
                        Menampilkan {{ $kelas->firstItem() }} - {{ $kelas->lastItem() }} dari {{ $kelas->total() }} kelas
                    </div>
                    
                    <div class="flex items-center justify-center">
                        <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center space-x-2">
                            <!-- Previous Button -->
                            @if ($kelas->onFirstPage())
                                <span class="inline-flex items-center px-3 py-2 rounded-lg bg-gray-100 text-gray-400 cursor-not-allowed">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                    </svg>
                                </span>
                            @else
                                <a href="{{ $kelas->previousPageUrl() }}" 
                                   class="inline-flex items-center px-3 py-2 rounded-lg bg-white text-gray-700 hover:bg-green-50 hover:text-green-700 border border-gray-200 hover:border-green-300 transition-all duration-200">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                    </svg>
                                </a>
                            @endif

                            <!-- Page Numbers -->
                            @php
                                $current = $kelas->currentPage();
                                $last = $kelas->lastPage();
                                $start = max(1, $current - 2);
                                $end = min($last, $current + 2);
                                
                                // Adjust start if we're near the end
                                if ($end - $start < 4 && $last > 5) {
                                    if ($current <= 3) {
                                        $end = min(5, $last);
                                    } else {
                                        $start = max(1, $last - 4);
                                    }
                                }
                            @endphp
                            
                            <!-- First Page -->
                            @if ($start > 1)
                                <a href="{{ $kelas->url(1) }}" 
                                   class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-white text-gray-700 hover:bg-green-50 hover:text-green-700 border border-gray-200 hover:border-green-300 transition-all duration-200 font-medium">
                                    1
                                </a>
                                @if ($start > 2)
                                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-lg text-gray-400">
                                        ...
                                    </span>
                                @endif
                            @endif
                            
                            <!-- Page Numbers -->
                            @for ($page = $start; $page <= $end; $page++)
                                @if ($page == $current)
                                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-gradient-to-r from-green-600 to-green-700 text-white font-semibold shadow-sm">
                                        {{ $page }}
                                    </span>
                                @else
                                    <a href="{{ $kelas->url($page) }}" 
                                       class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-white text-gray-700 hover:bg-green-50 hover:text-green-700 border border-gray-200 hover:border-green-300 transition-all duration-200 font-medium">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endfor
                            
                            <!-- Last Page -->
                            @if ($end < $last)
                                @if ($end < $last - 1)
                                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-lg text-gray-400">
                                        ...
                                    </span>
                                @endif
                                <a href="{{ $kelas->url($last) }}" 
                                   class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-white text-gray-700 hover:bg-green-50 hover:text-green-700 border border-gray-200 hover:border-green-300 transition-all duration-200 font-medium">
                                    {{ $last }}
                                </a>
                            @endif

                            <!-- Next Button -->
                            @if ($kelas->hasMorePages())
                                <a href="{{ $kelas->nextPageUrl() }}" 
                                   class="inline-flex items-center px-3 py-2 rounded-lg bg-white text-gray-700 hover:bg-green-50 hover:text-green-700 border border-gray-200 hover:border-green-300 transition-all duration-200">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            @else
                                <span class="inline-flex items-center px-3 py-2 rounded-lg bg-gray-100 text-gray-400 cursor-not-allowed">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </span>
                            @endif
                        </nav>
                    </div>
                    
                    <div class="text-sm text-gray-600 hidden sm:block">
                        Halaman {{ $kelas->currentPage() }} dari {{ $kelas->lastPage() }}
                    </div>
                </div>
            </div>
            @elseif($kelas->count() > 0)
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                <div class="text-sm text-gray-600">
                    Menampilkan {{ $kelas->count() }} kelas
                </div>
            </div>
            @endif

            <!-- Modal Hapus -->
            <div 
                x-show="open" 
                x-cloak
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 flex items-center justify-center bg-black/40 z-50 p-4"
            >
                <div 
                    x-show="open"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 transform scale-95"
                    x-transition:enter-end="opacity-100 transform scale-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100 transform scale-100"
                    x-transition:leave-end="opacity-0 transform scale-95"
                    class="bg-white rounded-2xl p-6 shadow-xl w-full max-w-sm mx-auto"
                >
                    <div class="text-center mb-4">
                        <div class="mx-auto w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mb-3">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
                            </svg>
                        </div>
                        <h2 class="text-xl font-semibold text-gray-800">Hapus Kelas?</h2>
                        <p class="text-gray-600 text-sm mt-2">
                            Kelas "<span x-text="deleteName" class="font-medium"></span>" akan dihapus permanen.
                        </p>
                        <p class="text-red-600 text-xs mt-2 font-medium">
                            Data tidak dapat dikembalikan!
                        </p>
                    </div>

                    <div class="flex gap-3">
                        <button 
                            @click="open = false"
                            class="flex-1 px-4 py-2.5 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-colors font-medium"
                        >
                            Batal
                        </button>

                        <!-- Form DELETE -->
                        <form 
                            :action="`/kelas/${deleteId}`" 
                            method="POST"
                            class="flex-1"
                        >
                            @csrf
                            @method('DELETE')
                            <button 
                                type="submit"
                                class="w-full px-4 py-2.5 bg-red-600 text-white rounded-xl hover:bg-red-700 transition-colors font-medium"
                            >
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Links - Compact for Kelas -->
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}" 
               class="bg-white p-3 rounded-xl shadow border border-gray-100 hover:shadow-lg hover:border-blue-200 transition-all duration-200 group sm:p-4">
                <div class="flex flex-col items-center gap-2 sm:flex-row sm:gap-3">
                    <div class="p-2 rounded-lg bg-blue-50 group-hover:bg-blue-100 transition-colors sm:p-2">
                        <svg class="w-4 h-4 text-blue-600 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-gray-700 sm:text-sm">Dashboard</span>
                </div>
            </a>

            <!-- Siswa -->
            <a href="{{ route('siswa.index') }}" 
               class="bg-white p-3 rounded-xl shadow border border-gray-100 hover:shadow-lg hover:border-blue-200 transition-all duration-200 group sm:p-4">
                <div class="flex flex-col items-center gap-2 sm:flex-row sm:gap-3">
                    <div class="p-2 rounded-lg bg-blue-50 group-hover:bg-blue-100 transition-colors sm:p-2">
                        <svg class="w-4 h-4 text-blue-600 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-gray-700 sm:text-sm">Siswa</span>
                </div>
            </a>

            <!-- Jurusan -->
            <a href="{{ route('jurusan.index') }}" 
               class="bg-white p-3 rounded-xl shadow border border-gray-100 hover:shadow-lg hover:border-purple-200 transition-all duration-200 group sm:p-4">
                <div class="flex flex-col items-center gap-2 sm:flex-row sm:gap-3">
                    <div class="p-2 rounded-lg bg-purple-50 group-hover:bg-purple-100 transition-colors sm:p-2">
                        <svg class="w-4 h-4 text-purple-600 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-gray-700 sm:text-sm">Jurusan</span>
                </div>
            </a>

            <!-- Tahun Ajar -->
            <a href="{{ route('tahunajar.index') }}" 
               class="bg-white p-3 rounded-xl shadow border border-gray-100 hover:shadow-lg hover:border-orange-200 transition-all duration-200 group sm:p-4">
                <div class="flex flex-col items-center gap-2 sm:flex-row sm:gap-3">
                    <div class="p-2 rounded-lg bg-orange-50 group-hover:bg-orange-100 transition-colors sm:p-2">
                        <svg class="w-4 h-4 text-orange-600 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-gray-700 sm:text-sm">Tahun Ajar</span>
                </div>
            </a>
        </div>
    </div>
</x-app-layout>