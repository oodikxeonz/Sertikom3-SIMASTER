<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SchoolSys') }}</title>

        <!-- Favicon -->
        <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>📚</text></svg>">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- Alpine.js -->
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    </head>

    <body class="font-sans antialiased bg-gradient-to-br from-gray-50 via-white to-gray-100">
        <div class="min-h-screen flex flex-col justify-center items-center p-4 sm:p-6">
            
            <!-- Background Decorative Elements -->
            <div class="fixed inset-0 overflow-hidden pointer-events-none">
                <div class="absolute top-0 right-0 w-96 h-96 bg-blue-100 rounded-full opacity-10 blur-3xl -mr-48 -mt-48"></div>
                <div class="absolute bottom-0 left-0 w-80 h-80 bg-blue-50 rounded-full opacity-10 blur-3xl -ml-40 -mb-40"></div>
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-64 h-64 bg-blue-200 rounded-full opacity-5 blur-3xl"></div>
            </div>

            <!-- Header/Logo -->
            <div class="relative mb-8 text-center">
                <a href="/" class="inline-flex items-center gap-3 group">
                    <div class="p-3 rounded-xl bg-gradient-to-br from-blue-600 to-blue-700 text-white shadow-lg group-hover:shadow-xl transition-all duration-300 group-hover:scale-105">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div class="text-left">
                        <h1 class="text-2xl sm:text-3xl font-bold bg-gradient-to-r from-blue-600 to-blue-800 bg-clip-text text-transparent">
                            SIMASTER
                        </h1>
                        <p class="text-sm text-gray-600">Sistem Manajemen Sekolah</p>
                    </div>
                </a>
            </div>

            <!-- Main Content Slot -->
            <div class="relative w-full max-w-md">
                <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden backdrop-blur-sm bg-white/95">
                    <!-- Decorative top border -->
                    <div class="h-1 bg-gradient-to-r from-blue-600 via-blue-500 to-blue-600"></div>
                    
                    <div class="p-6 sm:p-8  ">
                        {{ $slot }}
                    </div>

                    <!-- Footer -->
                    <div class="px-6 sm:px-8 py-4 border-t border-gray-200 bg-gray-50/50">
                        <p class="text-center text-xs text-gray-600">
                            © {{ date('Y') }} Simaster • 
                            <span class="text-blue-600 font-medium">v1.0.0</span>
                        </p>
                    </div>
                </div>

                <!-- Additional Info / Links -->
                <div class="mt-4 text-center">
                    <p class="text-xs text-gray-500">
                        {{-- Display Laravel version if needed --}}
                        {{-- Laravel v{{ Illuminate\Foundation\Application::VERSION }} --}}
                        Sistem manajemen sekolah terpadu
                    </p>
                </div>
            </div>

        </div>

        <!-- Script untuk smooth transitions -->
        <script>
            // Add fade-in animation for page load
            document.addEventListener('DOMContentLoaded', function() {
                document.body.style.opacity = '0';
                document.body.style.transition = 'opacity 0.3s ease-in-out';
                
                setTimeout(() => {
                    document.body.style.opacity = '1';
                }, 50);
            });

            // Add keyboard navigation for forms
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' && e.target.tagName === 'INPUT' && !e.target.type === 'submit') {
                    e.preventDefault();
                    const form = e.target.closest('form');
                    if (form) {
                        const submitButton = form.querySelector('button[type="submit"]');
                        if (submitButton) submitButton.click();
                    }
                }
            });
        </script>
    </body>
</html>