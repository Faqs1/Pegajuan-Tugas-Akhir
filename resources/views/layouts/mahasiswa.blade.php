<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Mahasiswa')</title>

    <!-- Vite CSS - Hanya sekali saja -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        /* Smooth transitions */
        .sidebar-transition {
            transition: transform 0.3s ease-in-out, width 0.3s ease-in-out;
        }

        /* Hide scrollbar but keep functionality */
        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* Prevent horizontal scroll */
        body {
            overflow-x: hidden;
        }

        /* Custom color variables */
        .bg-custom-purple {
            background-color: #49036E;
        }

        .bg-custom-purple-dark {
            background-color: #3A0258;
        }

        .bg-custom-purple-light {
            background-color: #5A0488;
        }

        .text-custom-purple {
            color: #49036E;
        }

        .border-custom-purple {
            border-color: #49036E;
        }

        .hover\:bg-custom-purple-dark:hover {
            background-color: #3A0258;
        }

        .from-custom-purple {
            --tw-gradient-from: #49036E;
            --tw-gradient-to: rgba(73, 3, 110, 0);
            --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to);
        }

        .to-custom-purple-dark {
            --tw-gradient-to: #3A0258;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside id="sidebar" class="sidebar-transition fixed inset-y-0 left-0 z-50 w-64 bg-gradient-to-b from-custom-purple to-custom-purple-dark shadow-xl transform lg:translate-x-0 lg:static lg:inset-0 -translate-x-full">
            <div class="flex flex-col h-full">
                <!-- Logo -->
                <div class="flex items-center justify-between px-6 py-5 border-b border-custom-purple-dark">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center">
                            <i data-lucide="graduation-cap" class="w-6 h-6 text-custom-purple"></i>
                        </div>
                        <div>
                            <h1 class="text-white font-bold text-lg">Sidang TA</h1>
                            <p class="text-purple-200 text-xs">Mahasiswa Panel</p>
                        </div>
                    </div>
                    <button id="closeSidebar" class="lg:hidden text-white hover:bg-custom-purple-dark p-2 rounded-lg transition-colors duration-200">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <!-- Navigation -->
                <nav class="flex-1 px-4 py-6 overflow-y-auto hide-scrollbar">
                    <div class="space-y-2">
                        <!-- Dashboard -->
                        <a href="{{ route('mahasiswa.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 text-white hover:bg-custom-purple-dark rounded-lg transition-colors duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-custom-purple-dark' : '' }}">
                            <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                            <span class="font-medium">Dashboard</span>
                        </a>

                        <!-- Pengajuan Sidang -->
                        <a href="{{ route('mahasiswa.pengajuan.create') }}" class="flex items-center space-x-3 px-4 py-3 text-white hover:bg-custom-purple-dark rounded-lg transition-colors duration-200 {{ request()->routeIs('admin.pengajuan.*') ? 'bg-custom-purple-dark' : '' }}">
                            <i data-lucide="file-text" class="w-5 h-5"></i>
                            <span class="font-medium">Pengajuan Sidang</span>
                        </a>


                </nav>

                <!-- User Profile -->
                <div class="px-4 py-4 border-t border-custom-purple-dark">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-custom-purple-dark rounded-full flex items-center justify-center">
                            <!-- Ambil inisial dari nama user -->
                            <span class="text-white font-semibold text-sm">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <!-- Nama User -->
                            <p class="text-white font-medium text-sm truncate">
                                {{ Auth::user()->name }}
                            </p>
                            <!-- Email User -->
                            <p class="text-purple-200 text-xs truncate">
                                {{ Auth::user()->email }}
                            </p>

                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-white hover:bg-custom-purple-dark p-2 rounded-lg transition-colors duration-200" title="Logout">
                                <i data-lucide="log-out" class="w-5 h-5"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Overlay for mobile -->
        <div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden hidden"></div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden min-w-0">
            <!-- Header -->
            <header class="bg-white shadow-sm border-b border-gray-200">
                <div class="flex items-center justify-between px-4 sm:px-6 lg:px-8 py-4">
                    <div class="flex items-center space-x-4">
                        <button id="menuButton" class="lg:hidden text-gray-600 hover:text-gray-900 focus:outline-none transition-colors duration-200">
                            <i data-lucide="menu" class="w-6 h-6"></i>
                        </button>
                        <h2 class="text-xl font-semibold text-gray-800">@yield('header', 'Dashboard')</h2>
                    </div>

                    <div class="flex items-center space-x-4">
                        <!-- User Info untuk desktop -->
                        <div class="hidden lg:flex items-center space-x-3 bg-gray-100 px-4 py-2 rounded-lg">
                            <div class="w-8 h-8 bg-custom-purple rounded-full flex items-center justify-center">
                                <span class="text-white font-semibold text-xs">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </span>
                            </div>
                            <div class="text-sm">
                                <p class="font-medium text-gray-800">{{ Auth::user()->name }}</p>
                                <p class="text-gray-600 text-xs">{{ ucfirst(Auth::user()->role) }}</p>
                            </div>
                        </div>

                        
                    </div>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="flex-1 overflow-y-auto bg-gray-50 p-4 sm:p-6 lg:p-8">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Lucide Icons
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }

            // Sidebar toggle functionality
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const menuButton = document.getElementById('menuButton');
            const closeSidebar = document.getElementById('closeSidebar');

            function openSidebar() {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }

            function closeSidebarFunc() {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
                document.body.style.overflow = '';
            }

            // Event listeners
            if (menuButton) {
                menuButton.addEventListener('click', openSidebar);
            }

            if (closeSidebar) {
                closeSidebar.addEventListener('click', closeSidebarFunc);
            }

            if (overlay) {
                overlay.addEventListener('click', closeSidebarFunc);
            }

            // Close sidebar on escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeSidebarFunc();
                }
            });

            // Close sidebar when clicking on nav links in mobile
            const navLinks = document.querySelectorAll('nav a');
            navLinks.forEach(link => {
                link.addEventListener('click', () => {
                    if (window.innerWidth < 1024) { // lg breakpoint
                        closeSidebarFunc();
                    }
                });
            });
        });

        // Re-initialize Lucide icons when dynamic content is loaded
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
