<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Admin')</title>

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

        /* Dropdown animation */
        .dropdown-enter {
            max-height: 0;
            opacity: 0;
            overflow: hidden;
        }

        .dropdown-enter-active {
            max-height: 200px;
            opacity: 1;
            transition: max-height 0.3s ease-in-out, opacity 0.3s ease-in-out;
        }

        .dropdown-exit {
            max-height: 200px;
            opacity: 1;
        }

        .dropdown-exit-active {
            max-height: 0;
            opacity: 0;
            transition: max-height 0.3s ease-in-out, opacity 0.3s ease-in-out;
        }

        /* Rotate chevron icon */
        .rotate-180 {
            transform: rotate(180deg);
        }

        .transition-transform {
            transition: transform 0.2s ease-in-out;
        }

        /* Improved Hover Effects */
        .nav-item {
            position: relative;
            overflow: hidden;
        }

        .nav-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background-color: rgba(255, 255, 255, 0.5);
            transform: translateX(-100%);
            transition: transform 0.3s ease;
        }

        .nav-item:hover::before {
            transform: translateX(0);
        }

        .nav-link {
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 0.5rem;
        }

        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateX(4px);
        }

        .nav-link.active {
            background-color: rgba(255, 255, 255, 0.15);
            box-shadow: inset 0 0 20px rgba(255, 255, 255, 0.1);
        }

        .nav-link.active::before {
            transform: translateX(0);
            background-color: rgba(255, 255, 255, 0.8);
        }

        .submenu-link {
            transition: all 0.2s ease;
            position: relative;
            overflow: hidden;
        }

        .submenu-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            height: 60%;
            width: 3px;
            background-color: rgba(255, 255, 255, 0.3);
            border-radius: 0 3px 3px 0;
            opacity: 0;
            transition: opacity 0.2s ease;
        }

        .submenu-link:hover::before {
            opacity: 1;
        }

        .submenu-link:hover {
            background-color: rgba(255, 255, 255, 0.08);
            padding-left: 1.25rem;
        }

        .submenu-link.active {
            background-color: rgba(255, 255, 255, 0.12);
            color: white !important;
        }

        .submenu-link.active::before {
            opacity: 1;
            background-color: rgba(255, 255, 255, 0.8);
        }

        /* Dropdown button hover */
        .dropdown-btn:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        /* Header button hover */
        .header-btn {
            transition: all 0.2s ease;
            border-radius: 0.375rem;
            padding: 0.375rem;
        }

        .header-btn:hover {
            background-color: rgba(0, 0, 0, 0.05);
            transform: translateY(-1px);
        }

        /* Notification bell animation */
        @keyframes bell-shake {
            0% { transform: rotate(0deg); }
            25% { transform: rotate(5deg); }
            50% { transform: rotate(-5deg); }
            75% { transform: rotate(3deg); }
            100% { transform: rotate(0deg); }
        }

        .bell-animate:hover i {
            animation: bell-shake 0.5s ease-in-out;
        }

        /* Logout button hover */
        .logout-btn:hover {
            background-color: rgba(239, 68, 68, 0.2);
        }

        /* Mobile menu button hover */
        .menu-btn:hover {
            background-color: rgba(0, 0, 0, 0.05);
        }

        /* Overlay fade in/out */
        .overlay-fade {
            transition: opacity 0.3s ease;
        }

        /* Smooth dropdown height transition */
        .submenu-transition {
            transition: max-height 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
        }

        /* User profile hover */
        .user-profile:hover {
            background-color: rgba(255, 255, 255, 0.05);
        }

        /* Sidebar shadow on hover */
        #sidebar:hover {
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.2);
        }

        /* Active dropdown indicator */
        .has-active-submenu {
            background-color: rgba(255, 255, 255, 0.1);
        }
    </style>
</head>

<body class="bg-gray-100">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside id="sidebar"
            class="sidebar-transition fixed inset-y-0 left-0 z-50 w-64 bg-gradient-to-b from-blue-900 to-blue-800 shadow-xl transform lg:translate-x-0 lg:static lg:inset-0 -translate-x-full">
            <div class="flex flex-col h-full">
                <!-- Logo -->
                <div class="flex items-center justify-between px-6 py-5 border-b border-blue-700">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center transition-transform duration-200 hover:scale-105">
                            <i data-lucide="graduation-cap" class="w-6 h-6 text-blue-900"></i>
                        </div>
                        <div>
                            <h1 class="text-white font-bold text-lg">Sidang TA</h1>
                            <p class="text-blue-200 text-xs">Koordinator Tugas Akhir</p>
                        </div>
                    </div>
                    <button id="closeSidebar"
                        class="menu-btn lg:hidden text-white hover:bg-blue-700 p-2 rounded-lg transition-colors duration-200">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <!-- Navigation -->
                <nav class="flex-1 px-4 py-6 overflow-y-auto hide-scrollbar">
                    <div class="space-y-1">
                        <!-- Dashboard -->
                        <a href="{{ route('admin.dashboard') }}"
                            class="nav-item nav-link flex items-center space-x-3 px-4 py-3 text-white rounded-lg {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                            <span class="font-medium">Dashboard</span>
                        </a>

                        <!-- Pengajuan Sidang Dropdown -->
                        <div class="space-y-1 {{ request()->routeIs('admin.pengajuan.*') ? 'has-active-submenu' : '' }}">
                            <button id="pengajuanDropdown"
                                class="dropdown-btn w-full flex items-center justify-between space-x-3 px-4 py-3 text-white rounded-lg transition-colors duration-200 {{ request()->routeIs('admin.pengajuan.*') ? 'active' : '' }}">
                                <div class="flex items-center space-x-3">
                                    <i data-lucide="file-text" class="w-5 h-5"></i>
                                    <span class="font-medium">Pengajuan Sidang</span>
                                </div>
                                <i id="pengajuanChevron" data-lucide="chevron-down"
                                    class="w-4 h-4 transition-transform duration-200"></i>
                            </button>

                            <!-- Dropdown Menu -->
                            <div id="pengajuanSubmenu"
                                class="submenu-transition ml-2 pl-8 space-y-1 overflow-hidden {{ request()->routeIs('admin.pengajuan.*') ? '' : 'hidden' }}">
                                <!-- Sidang Proposal -->
                                <a href="{{ route('admin.pengajuan.index', ['tipe' => 'proposal']) }}"
                                    class="submenu-link block px-3 py-2 text-blue-200 rounded-lg transition-all duration-200 {{ request()->get('tipe') == 'proposal' ? 'active' : '' }}">
                                    <div class="flex items-center space-x-3">
                                        <i data-lucide="file-text" class="w-4 h-4"></i>
                                        <span class="text-sm">Sidang Proposal</span>
                                    </div>
                                </a>

                                <!-- Sidang Hasil -->
                                <a href="{{ route('admin.pengajuan.index', ['tipe' => 'hasil']) }}"
                                    class="submenu-link block px-3 py-2 text-blue-200 rounded-lg transition-all duration-200 {{ request()->get('tipe') == 'hasil' ? 'active' : '' }}">
                                    <div class="flex items-center space-x-3">
                                        <i data-lucide="file-check" class="w-4 h-4"></i>
                                        <span class="text-sm">Sidang Akhir</span>
                                    </div>
                                </a>
                            </div>
                        </div>

                        <!-- Jadwal Sidang -->
                        <a href="#"
                            class="nav-item nav-link flex items-center space-x-3 px-4 py-3 text-white rounded-lg">
                            <i data-lucide="calendar" class="w-5 h-5"></i>
                            <span class="font-medium">Jadwal Sidang</span>
                        </a>

                        <!-- Manajemen User -->
                        <a href="{{ route('admin.users.index') }}"
                            class="nav-item nav-link flex items-center space-x-3 px-4 py-3 text-white rounded-lg {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                            <i data-lucide="users" class="w-5 h-5"></i>
                            <span class="font-medium">Manajemen User</span>
                        </a>
                    </div>
                </nav>

                <!-- User Profile -->
                <div class="user-profile px-4 py-4 border-t border-blue-700 transition-colors duration-200">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center transition-transform duration-200 hover:scale-105">
                            <span class="text-white font-semibold">A</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-white font-medium text-sm truncate">Koordinator TA</p>
                            <p class="text-blue-200 text-xs truncate">admin@university.ac.id</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="logout-btn text-white hover:bg-red-600 p-2 rounded-lg transition-colors duration-200"
                                title="Logout">
                                <i data-lucide="log-out" class="w-5 h-5"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Overlay for mobile -->
        <div id="sidebarOverlay" class="overlay-fade fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden hidden"></div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden min-w-0">
            <!-- Header -->
            <header class="bg-white shadow-sm border-b border-gray-200">
                <div class="flex items-center justify-between px-4 sm:px-6 lg:px-8 py-4">
                    <div class="flex items-center space-x-4">
                        <button id="menuButton"
                            class="menu-btn lg:hidden text-gray-600 hover:text-gray-900 focus:outline-none transition-colors duration-200 p-2">
                            <i data-lucide="menu" class="w-6 h-6"></i>
                        </button>
                        <h2 class="text-xl font-semibold text-gray-800">
                            @if (request()->get('tipe') == 'proposal')
                                Pengajuan Sidang Proposal
                            @elseif(request()->get('tipe') == 'hasil')
                                Pengajuan Sidang Hasil
                            @else
                                @yield('header', 'Dashboard')
                            @endif
                        </h2>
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
                setTimeout(() => {
                    overlay.style.opacity = '1';
                }, 10);
                document.body.style.overflow = 'hidden';
            }

            function closeSidebarFunc() {
                sidebar.classList.add('-translate-x-full');
                overlay.style.opacity = '0';
                setTimeout(() => {
                    overlay.classList.add('hidden');
                }, 300);
                document.body.style.overflow = '';
            }

            // Event listeners for sidebar
            if (menuButton) {
                menuButton.addEventListener('click', openSidebar);
            }

            if (closeSidebar) {
                closeSidebar.addEventListener('click', closeSidebarFunc);
            }

            if (overlay) {
                overlay.addEventListener('click', closeSidebarFunc);
            }

            // Pengajuan Sidang Dropdown Toggle
            const pengajuanDropdown = document.getElementById('pengajuanDropdown');
            const pengajuanSubmenu = document.getElementById('pengajuanSubmenu');
            const pengajuanChevron = document.getElementById('pengajuanChevron');

            if (pengajuanDropdown) {
                pengajuanDropdown.addEventListener('click', function(e) {
                    e.preventDefault();
                    const isHidden = pengajuanSubmenu.classList.contains('hidden');

                    if (isHidden) {
                        // Show submenu
                        pengajuanSubmenu.classList.remove('hidden');
                        setTimeout(() => {
                            pengajuanSubmenu.style.maxHeight = pengajuanSubmenu.scrollHeight + 'px';
                        }, 10);
                        pengajuanChevron.classList.add('rotate-180');
                        pengajuanDropdown.parentElement.classList.add('has-active-submenu');
                    } else {
                        // Hide submenu
                        pengajuanSubmenu.style.maxHeight = '0';
                        setTimeout(() => {
                            pengajuanSubmenu.classList.add('hidden');
                            pengajuanSubmenu.style.maxHeight = '';
                        }, 300);
                        pengajuanChevron.classList.remove('rotate-180');
                        
                        // Remove active class if no submenu item is active
                        if (!pengajuanSubmenu.querySelector('.active')) {
                            pengajuanDropdown.parentElement.classList.remove('has-active-submenu');
                        }
                    }
                });
            }

            // Auto expand dropdown if current page is pengajuan
            if (window.location.pathname.includes('/admin/pengajuan')) {
                if (pengajuanSubmenu) {
                    pengajuanSubmenu.classList.remove('hidden');
                    pengajuanChevron.classList.add('rotate-180');
                    setTimeout(() => {
                        pengajuanSubmenu.style.maxHeight = pengajuanSubmenu.scrollHeight + 'px';
                    }, 100);
                }
            }

            // Close sidebar when clicking on nav links in mobile
            const navLinks = document.querySelectorAll('nav a');
            navLinks.forEach(link => {
                link.addEventListener('click', () => {
                    if (window.innerWidth < 1024) { // lg breakpoint
                        closeSidebarFunc();
                    }
                });
            });

            // Close sidebar on escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeSidebarFunc();
                }
            });

            // Add hover effect to submenu links
            const submenuLinks = document.querySelectorAll('.submenu-link');
            submenuLinks.forEach(link => {
                link.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateX(4px)';
                });
                
                link.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateX(0)';
                });
            });

            // Add active state to parent dropdown when submenu is active
            const activeSubmenuLink = document.querySelector('.submenu-link.active');
            if (activeSubmenuLink && pengajuanDropdown) {
                pengajuanDropdown.parentElement.classList.add('has-active-submenu');
            }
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