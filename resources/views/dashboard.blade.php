<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard') }}
            </h2>
            <div class="flex items-center gap-2 text-sm text-gray-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span>{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
            </div>
        </div>
    </x-slot>

    <div class="py-4 px-4 sm:py-6 sm:px-6 lg:px-8 max-w-7xl mx-auto space-y-6">

        <!-- Welcome Banner -->
        <div class="bg-gradient-to-br from-blue-600 via-blue-700 to-blue-800 rounded-2xl p-6 sm:p-8 text-white shadow-xl relative overflow-hidden">
            <!-- Decorative Background Elements -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-blue-500 rounded-full opacity-10 blur-3xl -mr-32 -mt-32"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-blue-400 rounded-full opacity-10 blur-3xl -ml-24 -mb-24"></div>
            
            <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="flex-1">
                    <h1 class="text-2xl sm:text-3xl font-bold mb-2 flex items-center gap-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                        </svg>
                        Selamat Datang, {{ Auth::user()->name }}!
                    </h1>
                    <p class="text-blue-100 text-sm sm:text-base">Sistem Manajemen Sekolah Terpadu</p>
                </div>
                <div class="flex flex-col sm:flex-row gap-3">
                    <div class="flex items-center gap-2 bg-white/10 backdrop-blur-sm rounded-xl px-4 py-3 border border-white/20">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div class="text-xs sm:text-sm">
                            <div class="opacity-75 text-xs">Terakhir login</div>
                            <div class="font-semibold">{{ Auth::user()->last_login_at ? \Carbon\Carbon::parse(Auth::user()->last_login_at)->diffForHumans() : 'Sekarang' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards - Optimized for Mobile 2 Columns -->
<div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 lg:gap-6">
    <!-- Total Siswa -->
    <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-lg border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
        <div class="flex items-center gap-3 sm:gap-4">
            <div class="p-2.5 sm:p-3 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 text-white shadow-lg shadow-blue-200">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <h3 class="text-xs sm:text-sm text-gray-500 font-medium truncate">Total Siswa</h3>
                <p class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-800 mt-0.5 sm:mt-1">{{ $totalSiswa }}</p>
            </div>
        </div>
    </div>

    <!-- Total Kelas -->    
    <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-lg border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
        <div class="flex items-center gap-3 sm:gap-4">
            <div class="p-2.5 sm:p-3 rounded-xl bg-gradient-to-br from-green-500 to-green-600 text-white shadow-lg shadow-green-200">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <h3 class="text-xs sm:text-sm text-gray-500 font-medium truncate">Total Kelas</h3>
                <p class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-800 mt-0.5 sm:mt-1">{{ $totalKelas }}</p>
            </div>
        </div>
    </div>

    <!-- Total Jurusan -->
    <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-lg border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
        <div class="flex items-center gap-3 sm:gap-4">
            <div class="p-2.5 sm:p-3 rounded-xl bg-gradient-to-br from-purple-500 to-purple-600 text-white shadow-lg shadow-purple-200">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <h3 class="text-xs sm:text-sm text-gray-500 font-medium truncate">Total Jurusan</h3>
                <p class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-800 mt-0.5 sm:mt-1">{{ $totalJurusan }}</p>
            </div>
        </div>
    </div>

    <!-- Total Tahun Ajar -->
    <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-lg border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
        <div class="flex items-center gap-3 sm:gap-4">
            <div class="p-2.5 sm:p-3 rounded-xl bg-gradient-to-br from-orange-500 to-orange-600 text-white shadow-lg shadow-orange-200">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <h3 class="text-xs sm:text-sm text-gray-500 font-medium truncate">Total Tahun Ajar</h3>
                <p class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-800 mt-0.5 sm:mt-1">{{ $totalTahunAjar }}</p>
            </div>
        </div>
    </div>
</div>
        <!-- Quick Actions (Mobile Optimized) -->
<div class="grid grid-cols-2 gap-3 sm:grid-cols-2 lg:grid-cols-4">
    <!-- Siswa - Minimal -->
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

    <!-- Kelas - Minimal -->
    <a href="{{ route('kelas.index') }}" 
       class="bg-white p-3 rounded-xl shadow border border-gray-100 hover:shadow-lg hover:border-green-200 transition-all duration-200 group sm:p-4">
        <div class="flex flex-col items-center gap-2 sm:flex-row sm:gap-3">
            <div class="p-2 rounded-lg bg-green-50 group-hover:bg-green-100 transition-colors sm:p-2">
                <svg class="w-4 h-4 text-green-600 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>
            <span class="text-xs font-medium text-gray-700 sm:text-sm">Kelas</span>
        </div>
    </a>

    <!-- Jurusan - Minimal -->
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

    <!-- Tahun Ajar - Minimal -->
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
        <!-- Filters and Search -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
            <form action="{{ route('dashboard') }}" method="GET" id="filterForm">
                <div class="flex flex-col lg:flex-row lg:items-end gap-4">
                    <!-- Filters -->
                    <div class="flex flex-col sm:flex-row gap-4 flex-1">
                        <div class="flex-1">
                            <label class="block text-xs font-semibold text-gray-700 mb-2 uppercase tracking-wide">Filter Kelas</label>
                            <select name="kelas_id" class="w-full border-gray-300 rounded-xl shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all py-2.5 text-sm" onchange="document.getElementById('filterForm').submit()">
                                <option value="">Semua Kelas</option>
                                @foreach($kelasList as $kelas)
                                    <option value="{{ $kelas->id }}" {{ request('kelas_id') == $kelas->id ? 'selected' : '' }}>
                                        {{ $kelas->nama_kelas }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex-1">
                            <label class="block text-xs font-semibold text-gray-700 mb-2 uppercase tracking-wide">Filter Jurusan</label>
                            <select name="jurusan_id" class="w-full border-gray-300 rounded-xl shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all py-2.5 text-sm" onchange="document.getElementById('filterForm').submit()">
                                <option value="">Semua Jurusan</option>
                                @foreach($jurusanList as $jurusan)
                                    <option value="{{ $jurusan->id }}" {{ request('jurusan_id') == $jurusan->id ? 'selected' : '' }}>
                                        {{ $jurusan->nama_jurusan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Search -->
                    <div class="flex-1 lg:max-w-md">
                        <label class="block text-xs font-semibold text-gray-700 mb-2 uppercase tracking-wide">Pencarian</label>
                        <div class="relative">
                            <input 
                                type="text" 
                                name="search" 
                                placeholder="Cari siswa..." 
                                value="{{ request('search') }}"
                                class="w-full border-gray-300 rounded-xl shadow-sm pl-11 pr-4 py-2.5 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all text-sm"
                            />
                            <svg class="absolute left-3.5 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>
                    
                    <!-- Search Button -->
                    <div class="flex gap-2">
                        <button type="submit" class="px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-xl hover:from-blue-700 hover:to-blue-800 shadow-lg hover:shadow-xl transition-all duration-200 font-medium flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            Cari
                        </button>
                        
                        @if(request()->has('kelas_id') || request()->has('jurusan_id') || request()->has('search'))
                        <a href="{{ route('dashboard') }}" class="px-4 py-2.5 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-all duration-200 font-medium flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Reset
                        </a>
                        @endif
                    </div>
                </div>  
            </form>
        </div>

        <!-- Table Section -->
        <div class="bg-white shadow-lg rounded-2xl overflow-hidden border border-gray-100">
            <!-- Table Header -->
            <div class="px-6 py-5 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-white">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Data Siswa Terbaru
                        @if($totalSiswa > 0)
                        <span class="text-sm font-normal text-gray-500">({{ $siswas->count() }} dari {{ $totalSiswa }})</span>
                        @endif
                    </h3>
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                            </svg>
                            Real-time Data
                        </span>
                    </div>
                </div>
            </div>
            
            <!-- Table Content -->
            @if($siswas->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                                Nama
                            </th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                                NISN
                            </th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                                Kelas
                            </th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                                Jurusan
                            </th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                                Status
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($siswas as $siswa)
                        <tr class="hover:bg-blue-50/50 transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10 rounded-full overflow-hidden">
    @if($siswa->avatar)
        <img src="{{ asset('storage/' . $siswa->avatar) }}" alt="{{ $siswa->nama_lengkap }}" class="h-10 w-10 object-cover">
    @else
        <div class="h-10 w-10 bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white font-semibold text-sm">
            {{ strtoupper(substr($siswa->nama_lengkap, 0, 2)) }}
        </div>
    @endif
</div>

                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $siswa->nama_lengkap }}</div>
                                       <div class="text-sm font-medium text-gray-800">
                                    @php
                                        $jk = $siswa->jenis_kelamin_formatted;
                                    @endphp
                                    <span class="px-2 py-1 rounded text-xs {{ $jk['badge'] }}">
                                        {{ $jk['text'] }}
                                    </span>
                                </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900 font-mono">{{ $siswa->nisn ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($siswa->kelas)
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                    {{ $siswa->kelas->nama_kelas }}
                                </span>
                                @else
                                <span class="text-sm text-gray-500">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($siswa->jurusan)
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                                    {{ $siswa->jurusan->nama_jurusan }}
                                </span>
                                @else
                                <span class="text-sm text-gray-500">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    Aktif
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Table Footer -->
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="text-sm text-gray-600">
                        Menampilkan {{ $siswas->count() }} siswa
                        @if(request()->has('kelas_id') || request()->has('jurusan_id') || request()->has('search'))
                        <span class="text-blue-600 font-medium"> (difilter)</span>
                        @endif
                    </div>
                    <div class="flex items-center gap-2">
                        @if($siswas->hasPages())
                        <div class="flex items-center gap-1">
                            @if($siswas->onFirstPage())
                            <button class="px-3 py-1.5 text-sm font-medium text-gray-400 bg-gray-100 border border-gray-300 rounded-lg cursor-not-allowed" disabled>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                </svg>
                            </button>
                            @else
                            <a href="{{ $siswas->previousPageUrl() }}" class="px-3 py-1.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors flex items-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                </svg>
                            </a>
                            @endif
                            
                            <span class="px-3 py-1.5 text-sm text-gray-700">
                                Halaman {{ $siswas->currentPage() }} dari {{ $siswas->lastPage() }}
                            </span>
                            
                            @if($siswas->hasMorePages())
                            <a href="{{ $siswas->nextPageUrl() }}" class="px-3 py-1.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors flex items-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                            @else
                            <button class="px-3 py-1.5 text-sm font-medium text-gray-400 bg-gray-100 border border-gray-300 rounded-lg cursor-not-allowed" disabled>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @else
            <!-- Empty State -->
            <div class="px-6 py-12 text-center">
                <div class="flex flex-col items-center gap-3 text-gray-500">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <p class="text-lg font-medium">Tidak ada data siswa.</p>
                    <p class="text-sm text-gray-600">
                        @if(request()->has('kelas_id') || request()->has('jurusan_id') || request()->has('search'))
                            Tidak ditemukan siswa dengan filter yang dipilih
                        @else
                            Belum ada data siswa yang terdaftar
                        @endif
                    </p>
                    @if(request()->has('kelas_id') || request()->has('jurusan_id') || request()->has('search'))
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 mt-2 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-200 font-medium">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        Reset Filter
                    </a>
                    @else
                    <a href="{{ route('siswa.create') }}" class="inline-flex items-center gap-2 px-4 py-2 mt-2 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-200 font-medium">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Siswa Pertama
                    </a>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>