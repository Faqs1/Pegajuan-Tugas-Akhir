<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Dosen')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        .sidebar-transition {
            transition: transform 0.3s ease-in-out, width 0.3s ease-in-out;
        }

        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .notification-dropdown {
            max-height: 400px;
            overflow-y: auto;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside id="sidebar" class="sidebar-transition fixed inset-y-0 left-0 z-50 w-64 bg-gradient-to-b from-blue-900 to-blue-800 shadow-xl transform lg:translate-x-0 lg:static lg:inset-0 -translate-x-full">
            <div class="flex flex-col h-full">
                <!-- Logo -->
                <div class="flex items-center justify-between px-6 py-5 border-b border-blue-700">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center">
                            <i data-lucide="graduation-cap" class="w-6 h-6 text-blue-900"></i>
                        </div>
                        <div>
                            <h1 class="text-white font-bold text-lg">Sidang TA</h1>
                            <p class="text-blue-200 text-xs">Portal Dosen</p>
                        </div>
                    </div>
                    <button id="closeSidebar" class="lg:hidden text-white hover:bg-blue-700 p-2 rounded-lg">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <!-- Navigation -->
                <nav class="flex-1 px-4 py-6 overflow-y-auto hide-scrollbar">
                    <div class="space-y-2">
                        <!-- Dashboard -->
                        <a href="{{ route('dosen.dashboard') }}"
                           class="flex items-center space-x-3 px-4 py-3 text-white hover:bg-blue-700 rounded-lg transition-colors duration-200 {{ request()->routeIs('dosen.dashboard') ? 'bg-blue-700' : '' }}">
                            <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                            <span class="font-medium">Dashboard</span>
                        </a>

                        <!-- Jadwal Sidang Saya -->
                        <a href="{{ route('dosen.pengajuan.index') }}"
                           class="flex items-center space-x-3 px-4 py-3 text-white hover:bg-blue-700 rounded-lg transition-colors duration-200 {{ request()->routeIs('dosen.pengajuan.*') ? 'bg-blue-700' : '' }}">
                            <i data-lucide="calendar" class="w-5 h-5"></i>
                            <span class="font-medium">Jadwal Sidang</span>
                        </a>

                        <!-- Riwayat -->
                        <a href="#"
                           class="flex items-center space-x-3 px-4 py-3 text-white hover:bg-blue-700 rounded-lg transition-colors duration-200 {{ request()->routeIs('dosen.riwayat') ? 'bg-blue-700' : '' }}">
                            <i data-lucide="clock" class="w-5 h-5"></i>
                            <span class="font-medium">Riwayat</span>
                        </a>

                        <!-- Divider -->
                        <div class="border-t border-blue-700 my-4"></div>
                    </div>
                </nav>

                <!-- User Profile -->
                <div class="px-4 py-4 border-t border-blue-700">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center">
                            <span class="text-white font-semibold">{{ substr(Auth::user()->name ?? 'D', 0, 1) }}</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-white font-medium text-sm truncate">{{ Auth::user()->name ?? 'Dosen' }}</p>
                            <p class="text-blue-200 text-xs truncate">{{ Auth::user()->email ?? 'dosen@university.ac.id' }}</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-white hover:bg-blue-700 p-2 rounded-lg transition-colors duration-200" title="Logout">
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
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header class="bg-white shadow-sm border-b border-gray-200">
                <div class="flex items-center justify-between px-4 sm:px-6 lg:px-8 py-4">
                    <div class="flex items-center space-x-4">
                        <button id="menuButton" class="lg:hidden text-gray-600 hover:text-gray-900 focus:outline-none">
                            <i data-lucide="menu" class="w-6 h-6"></i>
                        </button>
                        <h2 class="text-xl font-semibold text-gray-800">@yield('header', 'Dashboard')</h2>
                    </div>

                    <div class="flex items-center space-x-4">
                        <!-- Notifications -->
                       <div class="relative" x-data="{ open: false }">


</div>
                    </div>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="flex-1 overflow-y-auto bg-gray-50">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Alpine.js -->
    <script src="//unpkg.com/alpinejs" defer></script>

    <!-- Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Lucide Icons
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }

            // Sidebar toggle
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

            menuButton?.addEventListener('click', openSidebar);
            closeSidebar?.addEventListener('click', closeSidebarFunc);
            overlay?.addEventListener('click', closeSidebarFunc);

            // Close sidebar on escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeSidebarFunc();
                }
            });
        });

        // Mark notification as read
        function markAsRead(notificationId) {
            fetch(`/dosen/notifications/${notificationId}/read`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            }).then(response => {
                if (response.ok) {
                    // Remove unread indicator
                    const notificationElement = document.querySelector(`[data-notification="${notificationId}"]`);
                    if (notificationElement) {
                        notificationElement.classList.remove('bg-blue-50', 'border-l-4', 'border-blue-500');
                    }

                    // Update notification count
                    const countElement = document.querySelector('.notification-count');
                    if (countElement) {
                        const currentCount = parseInt(countElement.textContent);
                        if (currentCount > 1) {
                            countElement.textContent = currentCount - 1;
                        } else {
                            countElement.remove();
                        }
                    }
                }
            });
        }

        // Mark all notifications as read
        function markAllAsRead() {
            fetch('/dosen/notifications/read-all', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            }).then(response => {
                if (response.ok) {
                    // Remove all unread indicators and count
                    document.querySelectorAll('[data-notification]').forEach(element => {
                        element.classList.remove('bg-blue-50', 'border-l-4', 'border-blue-500');
                    });
                    document.querySelector('.notification-count')?.remove();
                }
            });
        }

        // Auto-dismiss alerts after 5 seconds
        const alerts = document.querySelectorAll('[role="alert"]');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            }, 5000);
        });
    </script>

    @stack('scripts')
</body>
</html>
