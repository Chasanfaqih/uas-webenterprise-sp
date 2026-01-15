<!DOCTYPE html>
<html class="dark" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sleepy Panda - @yield('title', 'Admin')</title>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                        display: ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        primary: "#3b82f6",
                        secondary: "#ec4899",
                        "background-light": "#f3f4f6",
                        "background-dark": "#161b2e",
                        "surface-light": "#ffffff",
                        "surface-dark": "#1f243a",
                        "input-dark": "#2a304a",
                        "sidebar-dark": "#0f1321",
                    },
                    borderRadius: {
                        DEFAULT: "0.75rem",
                    },
                },
            },
        };
    </script>
    <style>
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #161b2e; 
        }
        ::-webkit-scrollbar-thumb {
            background: #2a304a; 
            border-radius: 4px;
        }
        .bar-grow {
            animation: growUp 1s ease-out forwards;
            transform-origin: bottom;
            transform: scaleY(0);
        }
        @keyframes growUp {
            to { transform: scaleY(1); }
        }
        .sidebar-menu-item {
            transition: all 0.2s ease;
        }
        .sidebar-menu-item:hover {
            background: rgba(255, 255, 255, 0.05);
        }
        .sidebar-menu-item.active {
            background: rgba(99, 102, 241, 0.15);
            border-color: #6366f1;
        }
        .submenu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }
        .submenu.open {
            max-height: 200px;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-background-light dark:bg-background-dark text-gray-800 dark:text-gray-100 font-sans antialiased min-h-screen transition-colors duration-300">
    
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-[180px] bg-sidebar-dark fixed left-0 top-0 h-full z-40 flex flex-col border-r border-gray-800">
            <!-- Admin Site Title -->
            <div class="px-5 py-6">
                <h2 class="text-white text-lg font-semibold">Admin Site</h2>
            </div>

            <!-- Navigation Menu -->
            <nav class="flex-1 px-3 space-y-2">
                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}" class="sidebar-menu-item flex items-center px-4 py-3 rounded-lg border border-transparent text-gray-300 hover:text-white {{ request()->routeIs('dashboard') ? 'active text-white' : '' }}">
                    <span class="text-sm font-medium">Dashboard</span>
                </a>

                <!-- Jurnal -->
                <a href="{{ route('jurnal') }}" class="sidebar-menu-item flex items-center px-4 py-3 rounded-lg border border-transparent text-gray-300 hover:text-white {{ request()->routeIs('jurnal') ? 'active text-white' : '' }}">
                    <span class="text-sm font-medium">Jurnal</span>
                </a>

                <!-- Report -->
                <a href="{{ route('insomnia') }}" class="sidebar-menu-item flex items-center px-4 py-3 rounded-lg border border-transparent text-gray-300 hover:text-white {{ request()->routeIs('insomnia') ? 'active text-white' : '' }}">
                    <span class="text-sm font-medium">Report</span>
                </a>

                <!-- Database User (Expandable) -->
                <div class="space-y-1">
                    <button onclick="toggleDatabaseMenu()" class="sidebar-menu-item w-full flex items-center justify-between px-4 py-3 rounded-lg border text-gray-300 hover:text-white {{ request()->routeIs('users') || request()->routeIs('users.update') || request()->routeIs('users.reset-password') ? 'active text-white border-primary' : 'border-transparent' }}">
                        <span class="text-sm font-medium">Database User</span>
                        <span class="material-icons-outlined text-lg transition-transform duration-300" id="dbMenuArrow">expand_more</span>
                    </button>
                    
                    <!-- Submenu -->
                    <div id="databaseSubmenu" class="submenu {{ request()->routeIs('users') || request()->routeIs('users.update') || request()->routeIs('users.reset-password') ? 'open' : '' }}">
                        <a href="{{ route('users') }}" class="sidebar-menu-item flex items-center px-4 py-2.5 ml-4 rounded-lg border border-transparent text-gray-400 hover:text-white text-sm {{ request()->routeIs('users') ? 'active text-white' : '' }}">
                            View Users
                        </a>
                        <a href="{{ route('users.update') }}" class="sidebar-menu-item flex items-center px-4 py-2.5 ml-4 rounded-lg border border-transparent text-gray-400 hover:text-white text-sm {{ request()->routeIs('users.update') ? 'active text-white' : '' }}">
                            Update Data
                        </a>
                        <a href="{{ route('users.reset-password') }}" class="sidebar-menu-item flex items-center px-4 py-2.5 ml-4 rounded-lg border border-transparent text-gray-400 hover:text-white text-sm {{ request()->routeIs('users.reset-password') ? 'active text-white' : '' }}">
                            Reset Password
                        </a>
                    </div>
                </div>
            </nav>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 ml-[180px] flex flex-col min-h-screen">
            <!-- Top Navbar -->
            <nav class="sticky top-0 z-50 bg-surface-light dark:bg-surface-dark border-b border-gray-200 dark:border-gray-800 px-6 py-4 shadow-sm">
                <div class="flex items-center justify-between">
                    <!-- Logo -->
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 flex items-center justify-center">
                            <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path class="dark:fill-white fill-gray-800" d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM8.5 8C9.33 8 10 8.67 10 9.5C10 10.33 9.33 11 8.5 11C7.67 11 7 10.33 7 9.5C7 8.67 7.67 8 8.5 8ZM17 16H7V14H17V16ZM15.5 11C14.67 11 14 10.33 14 9.5C14 8.67 14.67 8 15.5 8C16.33 8 17 8.67 17 9.5C17 10.33 16.33 11 15.5 11Z" fill="white"></path>
                            </svg>
                        </div>
                        <span class="text-xl font-bold tracking-tight dark:text-white text-gray-900">Sleepy Panda</span>
                    </div>

                    <!-- Search Bar -->
                    <div class="hidden md:flex flex-1 max-w-md mx-8">
                        <div class="relative w-full">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                                <span class="material-icons-outlined text-gray-400">search</span>
                            </span>
                            <input class="w-full py-2.5 pl-10 pr-4 bg-gray-100 dark:bg-input-dark text-gray-900 dark:text-gray-200 rounded-full border-none focus:ring-2 focus:ring-primary placeholder-gray-400 transition-colors" placeholder="Search" type="text"/>
                        </div>
                    </div>

                    <!-- Right Side -->
                    <div class="flex items-center gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-gray-300 overflow-hidden border-2 border-transparent hover:border-primary transition cursor-pointer">
                                <img alt="User Profile" class="w-full h-full object-cover" src="https://ui-avatars.com/api/?name={{ Auth::user()->name ?? 'Admin' }}&background=6366f1&color=fff"/>
                            </div>
                            <span class="hidden sm:block text-sm font-medium dark:text-gray-200">Halo, {{ Auth::user()->name ?? 'Anthony' }}</span>
                        </div>
                        <!-- Logout Button -->
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="p-2 text-gray-500 dark:text-gray-300 hover:bg-red-100 dark:hover:bg-red-900/30 hover:text-red-600 rounded-full transition" title="Logout">
                                <span class="material-icons-outlined">logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </nav>

            <!-- Page Content -->
            <main class="flex-1 p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        // Dark mode default
        document.documentElement.classList.add('dark');

        // Toggle Database Menu
        function toggleDatabaseMenu() {
            const submenu = document.getElementById('databaseSubmenu');
            const arrow = document.getElementById('dbMenuArrow');
            
            submenu.classList.toggle('open');
            
            if (submenu.classList.contains('open')) {
                arrow.style.transform = 'rotate(180deg)';
            } else {
                arrow.style.transform = 'rotate(0deg)';
            }
        }

        // Auto open submenu if on database pages
        document.addEventListener('DOMContentLoaded', function() {
            const submenu = document.getElementById('databaseSubmenu');
            const arrow = document.getElementById('dbMenuArrow');
            
            if (submenu.classList.contains('open')) {
                arrow.style.transform = 'rotate(180deg)';
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
