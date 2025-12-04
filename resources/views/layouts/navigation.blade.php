<div x-data="{ accountOpen: false, sidebarOpen: false }" class="flex h-screen">

   <!-- Mobile Toggle Button -->
<button 
    x-show="!sidebarOpen"
    x-transition
    @click="sidebarOpen = true"
    class="lg:hidden fixed top-4 left-4 z-50 p-2.5 rounded-lg bg-blue-600 text-white shadow-lg hover:bg-blue-700 active:scale-95 transition-all duration-200">
    
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M4 6h16M4 12h16M4 18h16" />
    </svg>

</button>


    <!-- Overlay untuk Mobile -->
    <div x-show="sidebarOpen" 
        x-cloak
        @click="sidebarOpen = false"
        x-transition:enter="transition-opacity ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="lg:hidden fixed inset-0 z-30 bg-black/50 backdrop-blur-sm">
    </div>

    <!-- Sidebar -->
    <nav x-cloak
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed lg:static left-0 top-0 z-40 h-full w-72 bg-white border-r border-gray-200 flex flex-col shadow-xl lg:shadow-none transition-transform duration-300 ease-in-out lg:translate-x-0">

        <!-- Logo Section -->
        <div class="px-4 py-5 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-white flex-shrink-0">
            <div class="flex items-center justify-between gap-3">
                <!-- Logo + Text -->
                <div class="flex items-center gap-3 flex-1 min-w-0">
                    <div class="p-2.5 rounded-xl bg-gradient-to-br from-blue-600 to-blue-700 text-white shadow-lg flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h1 class="font-bold text-lg text-blue-800 truncate">SIMASTER</h1>
                        <p class="text-xs text-blue-600/70 truncate">Sistem Manajemen Sekolah</p>
                    </div>
                </div>

                <!-- Close Button (Mobile Only) -->
                <button @click="sidebarOpen = false"
                        class="lg:hidden p-1.5 rounded-lg text-gray-500 hover:bg-gray-100 hover:text-gray-700 transition-colors duration-200 flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Menu Navigation -->
        <div class="flex-1 px-4 py-4 space-y-1.5 overflow-y-auto scrollbar-thin scrollbar-thumb-blue-200 scrollbar-track-transparent">

            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}"
                @click="sidebarOpen = false"
                class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group
                hover:bg-blue-50 hover:shadow-sm hover:translate-x-1
                {{ request()->routeIs('dashboard') ? 'bg-blue-100 text-blue-700 shadow-sm' : 'text-gray-700' }}">
                <div class="p-2 rounded-lg bg-blue-50 group-hover:bg-blue-100 transition-colors">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                </div>
                <span class="font-medium text-sm">Dashboard</span>
            </a>

            <!-- Tahun Ajar -->
            <a href="{{ route('tahunajar.index') }}"
                @click="sidebarOpen = false"
                class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group
                hover:bg-orange-50 hover:shadow-sm hover:translate-x-1
                {{ request()->is('tahunajar*') ? 'bg-orange-100 text-orange-700 shadow-sm' : 'text-gray-700' }}">
                <div class="p-2 rounded-lg bg-orange-50 group-hover:bg-orange-100 transition-colors">
                    <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <span class="font-medium text-sm">Tahun Ajar</span>
            </a>

            <!-- Jurusan -->
            <a href="{{ route('jurusan.index') }}"
                @click="sidebarOpen = false"
                class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group
                hover:bg-purple-50 hover:shadow-sm hover:translate-x-1
                {{ request()->is('jurusan*') ? 'bg-purple-100 text-purple-700 shadow-sm' : 'text-gray-700' }}">
                <div class="p-2 rounded-lg bg-purple-50 group-hover:bg-purple-100 transition-colors">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                    </svg>
                </div>
                <span class="font-medium text-sm">Jurusan</span>
            </a>

            <!-- Kelas -->
            <a href="{{ route('kelas.index') }}"
                @click="sidebarOpen = false"
                class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group
                hover:bg-green-50 hover:shadow-sm hover:translate-x-1
                {{ request()->is('kelas*') ? 'bg-green-100 text-green-700 shadow-sm' : 'text-gray-700' }}">
                <div class="p-2 rounded-lg bg-green-50 group-hover:bg-green-100 transition-colors">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <span class="font-medium text-sm">Kelas</span>
            </a>

            <!-- Siswa -->
            <a href="{{ route('siswa.index') }}"
                @click="sidebarOpen = false"
                class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group
                hover:bg-blue-50 hover:shadow-sm hover:translate-x-1
                {{ request()->is('siswa*') ? 'bg-blue-100 text-blue-700 shadow-sm' : 'text-gray-700' }}">
                <div class="p-2 rounded-lg bg-blue-50 group-hover:bg-blue-100 transition-colors">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
                <span class="font-medium text-sm">Siswa</span>
            </a>

            <!-- Admin: User Management -->
            @if(auth()->user()->role === 'admin')
            <a href="{{ route('users.index') }}"
                @click="sidebarOpen = false"
                class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group
                hover:bg-indigo-50 hover:shadow-sm hover:translate-x-1
                {{ request()->is('users*') ? 'bg-indigo-100 text-indigo-700 shadow-sm' : 'text-gray-700' }}">
                <div class="p-2 rounded-lg bg-indigo-50 group-hover:bg-indigo-100 transition-colors">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <span class="font-medium text-sm">User Management</span>
            </a>
            @endif
        </div>

        <!-- User Profile Section -->
        <div class="p-4 border-t border-gray-200 bg-gradient-to-r from-white to-gray-50 relative flex-shrink-0">

            <button @click="accountOpen = !accountOpen"
                class="w-full flex items-center gap-3 px-3 py-3 rounded-xl hover:bg-gray-100 transition-all duration-200 active:scale-98">

                <!-- Avatar -->
              <!-- Avatar: gambar jika ada, kalau tidak initials -->
        <div class="w-11 h-11 rounded-full overflow-hidden shadow-md bg-gradient-to-br from-indigo-600 to-indigo-500 flex-shrink-0 flex items-center justify-center text-white font-semibold text-sm">
            @if(Auth::user()->avatar)
                <img src="{{ Storage::url(Auth::user()->avatar) }}" 
                     alt="{{ Auth::user()->name }}"
                     class="w-full h-full object-cover">
            @else
                {{ Str::upper(Str::substr(Auth::user()->name, 0, 2)) }}
            @endif
        </div>

                <!-- User Info -->
                <div class="flex-1 text-left min-w-0">
                    <p class="text-sm font-semibold text-gray-800 truncate">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                </div>

                <!-- Arrow -->
                <svg class="w-5 h-5 text-gray-400 transition-transform duration-200 flex-shrink-0"
                    :class="accountOpen ? 'rotate-180' : ''"
                    fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z"
                        clip-rule="evenodd" />
                </svg>
            </button>

            <!-- Dropdown Menu -->
            <div x-show="accountOpen" 
                x-cloak
                @click.away="accountOpen = false"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-2"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 translate-y-2"
                class="absolute left-4 right-4 bottom-full mb-2 lg:left-full lg:right-auto lg:bottom-0 lg:ml-3 lg:mb-0 w-auto lg:w-56 bg-white border border-gray-200 rounded-xl shadow-xl py-2 z-50">

                <a href="{{ route('users.edit', Auth::user()->id) }}"
                    class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-indigo-50 transition-colors">
                    <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span class="font-medium">Profile Settings</span>
                </a>

                <div class="my-1 border-t border-gray-100"></div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span class="font-medium">Log Out</span>
                    </button>
                </form>
            </div>
        </div>

    </nav>
</div>

<style>
    /* Custom scrollbar */
    .scrollbar-thin::-webkit-scrollbar {
        width: 6px;
    }
    
    .scrollbar-thin::-webkit-scrollbar-track {
        background: transparent;
    }
    
    .scrollbar-thin::-webkit-scrollbar-thumb {
        background: #BFDBFE;
        border-radius: 3px;
    }
    
    .scrollbar-thin::-webkit-scrollbar-thumb:hover {
        background: #93C5FD;
    }

    /* Hide scrollbar for Firefox */
    .scrollbar-thin {
        scrollbar-width: thin;
        scrollbar-color: #BFDBFE transparent;
    }
</style>