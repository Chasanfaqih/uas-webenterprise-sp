<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sleepy Panda - Insomnia Alert Dashboard</title>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined|Material+Icons+Round" rel="stylesheet"/>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#FF5A5F",
                        accent: "#00D1FF",
                        "background-light": "#F3F4F6",
                        "background-dark": "#0B1120",
                        "card-dark": "#161B2D",
                        "surface-dark": "#27293d",
                        "input-dark": "#2E2F4F",
                        "text-primary": "#FFFFFF",
                        "text-secondary": "#9CA3AF",
                        "border-dark": "#2d3748",
                    },
                    fontFamily: {
                        sans: ["Poppins", "sans-serif"],
                        display: ["Poppins", "sans-serif"],
                    },
                    borderRadius: {
                        DEFAULT: "0.5rem",
                    },
                    boxShadow: {
                        'glow': '0 0 15px rgba(255, 90, 95, 0.4)',
                    }
                },
            },
        };
    </script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #161B2D; 
        }
        ::-webkit-scrollbar-thumb {
            background: #2E2F4F; 
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #4B5563; 
        }
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        .bar-gradient {
            background: linear-gradient(180deg, #FF5A5F 0%, rgba(255, 90, 95, 0.6) 100%);
        }
        .bar-gradient-dim {
            background: linear-gradient(180deg, rgba(255, 90, 95, 0.7) 0%, rgba(255, 90, 95, 0.3) 100%);
        }
        .section { display: none; }
        .section.active { display: block; }
        .bar-grow {
            animation: growUp 0.8s ease-out forwards;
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
</head>
<body class="bg-background-light dark:bg-background-dark text-gray-800 dark:text-text-primary min-h-screen transition-colors duration-300">
    
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-[180px] bg-[#0f1321] fixed left-0 top-0 h-full z-40 flex flex-col border-r border-gray-800">
            <div class="px-5 py-6">
                <h2 class="text-white text-lg font-semibold">Admin Site</h2>
            </div>
            <nav class="flex-1 px-3 space-y-2">
                <a href="{{ route('dashboard') }}" class="sidebar-menu-item flex items-center px-4 py-3 rounded-lg border border-transparent text-gray-300 hover:text-white">
                    <span class="text-sm font-medium">Dashboard</span>
                </a>
                <a href="{{ route('jurnal') }}" class="sidebar-menu-item flex items-center px-4 py-3 rounded-lg border border-transparent text-gray-300 hover:text-white">
                    <span class="text-sm font-medium">Jurnal</span>
                </a>
                <a href="{{ route('insomnia') }}" class="sidebar-menu-item active flex items-center px-4 py-3 rounded-lg border border-primary text-white">
                    <span class="text-sm font-medium">Report</span>
                </a>
                <div class="space-y-1">
                    <button onclick="toggleDatabaseMenu()" class="sidebar-menu-item w-full flex items-center justify-between px-4 py-3 rounded-lg border border-transparent text-gray-300 hover:text-white">
                        <span class="text-sm font-medium">Database User</span>
                        <span class="material-icons-outlined text-lg transition-transform duration-300" id="dbMenuArrow">expand_more</span>
                    </button>
                    <div id="databaseSubmenu" class="submenu">
                        <a href="{{ route('users.update') }}" class="sidebar-menu-item flex items-center px-4 py-2.5 ml-4 rounded-lg border border-transparent text-gray-400 hover:text-white text-sm">
                            Update Data
                        </a>
                        <a href="{{ route('users.reset-password') }}" class="sidebar-menu-item flex items-center px-4 py-2.5 ml-4 rounded-lg border border-transparent text-gray-400 hover:text-white text-sm">
                            Reset Password
                        </a>
                    </div>
                </div>
            </nav>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 ml-[180px] flex flex-col min-h-screen">
            <!-- Navbar -->
            <nav class="sticky top-0 z-50 w-full px-6 py-4 flex items-center justify-between bg-white dark:bg-card-dark border-b border-gray-200 dark:border-gray-800 shadow-sm">
                <div class="flex items-center gap-2">
                    <div class="w-10 h-10 flex items-center justify-center">
                        <img src="{{ asset('images/panda-icon.png') }}" alt="Sleepy Panda" class="w-10 h-10 object-contain" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                        <i class="fa-solid fa-paw text-3xl text-white hidden"></i>
                    </div>
                    <h1 class="text-2xl font-bold tracking-tight dark:text-white text-gray-900">Sleepy Panda</h1>
                </div>
                <div class="hidden md:flex items-center bg-gray-100 dark:bg-[#1F243A] rounded-full px-4 py-2 w-96 border border-gray-200 dark:border-gray-700 focus-within:border-primary transition-colors">
                    <span class="material-icons-round text-gray-400">search</span>
                    <input class="bg-transparent border-none focus:ring-0 text-sm w-full text-gray-800 dark:text-gray-200 placeholder-gray-500 ml-2" placeholder="Search" type="text"/>
                </div>
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-full bg-gray-300 dark:bg-gray-700 overflow-hidden flex items-center justify-center border border-gray-200 dark:border-gray-600">
                        <img alt="User Profile" class="w-full h-full object-cover" src="https://ui-avatars.com/api/?name={{ Auth::user()->name ?? 'User' }}&background=6366f1&color=fff"/>
                    </div>
                    <span class="hidden sm:block text-sm font-medium text-gray-700 dark:text-gray-300">Halo, {{ Auth::user()->name ?? 'User' }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="p-2 text-gray-500 dark:text-gray-300 hover:bg-red-100 dark:hover:bg-red-900/30 hover:text-red-600 rounded-full transition" title="Logout">
                            <span class="material-icons-outlined">logout</span>
                        </button>
                    </form>
                </div>
            </nav>

    <main class="max-w-[1600px] mx-auto p-6 space-y-8">
        
        <!-- Global Dropdown Menu -->
        <div class="flex justify-end">
            <div class="relative inline-block text-left">
                <button id="dropdownBtn" onclick="toggleDropdown()" class="inline-flex justify-between w-32 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm px-4 py-2 bg-white dark:bg-card-dark text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-[#1F243A] focus:outline-none" type="button">
                    <span id="dropdownLabel">Daily</span>
                    <span class="material-icons-round text-lg ml-2">expand_more</span>
                </button>
                <div id="dropdownMenu" class="hidden absolute right-0 mt-2 w-32 bg-white dark:bg-card-dark divide-y divide-gray-100 dark:divide-gray-700 rounded-lg shadow-lg ring-1 ring-black ring-opacity-5 z-30">
                    <div class="py-1">
                        <a href="#" onclick="showSection('daily'); return false;" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-[#1F243A] transition">Daily</a>
                        <a href="#" onclick="showSection('weekly'); return false;" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-[#1F243A] transition">Weekly</a>
                        <a href="#" onclick="showSection('monthly'); return false;" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-[#1F243A] transition">Monthly</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- DAILY SECTION -->
        <div id="dailySection" class="section active space-y-8">
            <!-- Stats Cards - Daily -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white dark:bg-card-dark rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-800 flex flex-col justify-between h-32 hover:border-gray-300 dark:hover:border-gray-600 transition-colors">
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Total Users</p>
                    <div class="flex items-center gap-4 mt-2">
                        <span class="material-icons-round text-4xl text-accent font-thin">person_outline</span>
                        <span class="text-3xl font-bold dark:text-white text-gray-800">5500</span>
                    </div>
                </div>
                <div class="bg-white dark:bg-card-dark rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-800 flex flex-col justify-between h-32 hover:border-gray-300 dark:hover:border-gray-600 transition-colors">
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Insomnia Cases</p>
                    <div class="flex items-center gap-4 mt-2">
                        <span class="material-icons-round text-4xl text-primary font-thin">person_outline</span>
                        <span class="text-3xl font-bold dark:text-white text-gray-800">700</span>
                    </div>
                </div>
                <div class="bg-white dark:bg-card-dark rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-800 flex flex-col justify-between h-32 hover:border-gray-300 dark:hover:border-gray-600 transition-colors">
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Time to Sleep</p>
                    <div class="flex items-center gap-4 mt-2">
                        <span class="material-icons-round text-4xl text-gray-400 dark:text-gray-500 font-thin">schedule</span>
                        <span class="text-3xl font-bold dark:text-white text-gray-800">110 <span class="text-lg font-normal text-gray-500">min</span></span>
                    </div>
                </div>
                <div class="bg-white dark:bg-card-dark rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-800 flex flex-col justify-between h-32 hover:border-gray-300 dark:hover:border-gray-600 transition-colors">
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Average Sleep Time</p>
                    <div class="flex items-center gap-4 mt-2">
                        <span class="material-icons-round text-4xl text-gray-400 dark:text-gray-500 font-thin">schedule</span>
                        <span class="text-3xl font-bold dark:text-white text-gray-800">5.5 <span class="text-lg font-normal text-gray-500">h</span></span>
                    </div>
                </div>
            </div>

            <!-- Main Content - Daily -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 space-y-6">
                    <!-- Chart - Daily -->
                    <div class="bg-white dark:bg-card-dark rounded-2xl p-6 h-[500px] shadow-sm flex flex-col relative border border-gray-200 dark:border-gray-800">
                        <div class="flex justify-between items-start mb-6">
                            <h3 class="text-lg font-medium text-gray-700 dark:text-gray-300">Users</h3>
                            <div class="bg-gray-100 dark:bg-[#232942] px-3 py-1 rounded-md flex items-center gap-2 cursor-pointer shadow-sm border border-gray-200 dark:border-gray-700">
                                <span class="text-xs font-semibold text-gray-600 dark:text-gray-300">13 Agustus 2023</span>
                                <span class="material-icons-round text-sm text-gray-400">arrow_drop_down</span>
                            </div>
                        </div>
                        <div class="flex-1 flex w-full h-full">
                            <div class="flex flex-col justify-between text-xs text-gray-400 dark:text-gray-500 text-right pr-4 pb-8 h-full font-mono">
                                <span>2500</span>
                                <span>2000</span>
                                <span>1000</span>
                                <span>100</span>
                                <span>10</span>
                                <span>0</span>
                            </div>
                            <div class="flex-1 flex items-end justify-between px-2 pb-8 h-full relative">
                                <div class="absolute inset-0 flex flex-col justify-between pointer-events-none pb-8 opacity-10 z-0">
                                    <div class="w-full border-t border-gray-400"></div>
                                    <div class="w-full border-t border-gray-400"></div>
                                    <div class="w-full border-t border-gray-400"></div>
                                    <div class="w-full border-t border-gray-400"></div>
                                    <div class="w-full border-t border-gray-400"></div>
                                    <div class="w-full border-t border-gray-400"></div>
                                </div>
                                <div class="flex flex-col items-center w-1/7 gap-2 h-full justify-end group z-10">
                                    <div class="w-full max-w-[40px] bar-gradient-dim rounded-t-sm h-[40%] group-hover:brightness-110 transition-all bar-grow"></div>
                                    <span class="text-xs text-gray-400">22:00</span>
                                </div>
                                <div class="flex flex-col items-center w-1/7 gap-2 h-full justify-end group z-10">
                                    <div class="w-full max-w-[40px] bar-gradient-dim rounded-t-sm h-[20%] group-hover:brightness-110 transition-all bar-grow" style="animation-delay: 0.1s;"></div>
                                    <span class="text-xs text-gray-400">23:00</span>
                                </div>
                                <div class="flex flex-col items-center w-1/7 gap-2 h-full justify-end group z-10">
                                    <div class="w-full max-w-[40px] bar-gradient rounded-t-sm h-[40%] shadow-glow bar-grow" style="animation-delay: 0.2s;"></div>
                                    <span class="text-xs text-gray-400">00:00</span>
                                </div>
                                <div class="flex flex-col items-center w-1/7 gap-2 h-full justify-end group z-10">
                                    <div class="w-full max-w-[40px] bar-gradient rounded-t-sm h-[65%] shadow-glow bar-grow" style="animation-delay: 0.3s;"></div>
                                    <span class="text-xs text-gray-400">01:00</span>
                                </div>
                                <div class="flex flex-col items-center w-1/7 gap-2 h-full justify-end group z-10">
                                    <div class="w-full max-w-[40px] bar-gradient rounded-t-sm h-[55%] shadow-glow bar-grow" style="animation-delay: 0.4s;"></div>
                                    <span class="text-xs text-gray-400">02:00</span>
                                </div>
                                <div class="flex flex-col items-center w-1/7 gap-2 h-full justify-end group z-10">
                                    <div class="w-full max-w-[40px] bar-gradient-dim rounded-t-sm h-[40%] group-hover:brightness-110 transition-all bar-grow" style="animation-delay: 0.5s;"></div>
                                    <span class="text-xs text-gray-400">03:00</span>
                                </div>
                                <div class="flex flex-col items-center w-1/7 gap-2 h-full justify-end group z-10">
                                    <div class="w-full max-w-[40px] bar-gradient-dim rounded-t-sm h-[30%] group-hover:brightness-110 transition-all bar-grow" style="animation-delay: 0.6s;"></div>
                                    <span class="text-xs text-gray-400">04:00</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Alert Cards - Daily -->
                <div class="lg:col-span-1 flex flex-col space-y-4">
                    <div class="bg-gray-100 dark:bg-card-dark py-4 px-6 rounded-lg text-center shadow-sm border border-gray-200 dark:border-gray-800">
                        <h2 class="text-lg font-bold text-gray-800 dark:text-white">Alert Insomnia Terbaru</h2>
                    </div>
                    <div class="flex flex-col gap-4 max-h-[500px] overflow-y-auto pr-2">
                        @for ($i = 0; $i < 4; $i++)
                        <div class="bg-white dark:bg-card-dark rounded-xl p-4 shadow-sm border-l-4 border-primary border-t border-r border-b border-gray-200 dark:border-gray-800">
                            <div class="flex justify-between items-center text-[10px] text-gray-400 mb-2">
                                <span>13 Agustus 2023</span>
                                <span>{{ ($i + 1) * 30 }} menit yang lalu</span>
                            </div>
                            <div class="flex items-start gap-3">
                                <div class="mt-1">
                                    <span class="material-icons-round text-primary text-2xl">notifications_active</span>
                                </div>
                                <div class="flex-1">
                                    <div class="flex justify-between items-start mb-1">
                                        <div class="flex items-center gap-2">
                                            <span class="text-lg">😁</span>
                                            <span class="text-xs text-gray-500 dark:text-gray-400">User ID #{{ 12145 + $i * 1000 }}</span>
                                        </div>
                                        <div class="text-right">
                                            <div class="flex items-center justify-end gap-1 text-[10px] text-gray-500">
                                                <i class="fa-regular fa-clock text-primary"></i>
                                                <span>Avg Sleep</span>
                                            </div>
                                            <span class="text-xs font-semibold text-gray-700 dark:text-gray-200">1 Jam {{ 30 - $i * 5 }} Menit</span>
                                        </div>
                                    </div>
                                    <div class="mt-2 text-xs text-gray-700 dark:text-white bg-gray-100 dark:bg-gray-800/80 p-2 rounded-md border border-gray-200 dark:border-gray-700">
                                        Tidak Tidur selama {{ 29 + $i * 3 }} jam terakhir
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endfor
                    </div>
                </div>
            </div>
        </div>

        <!-- WEEKLY SECTION -->
        <div id="weeklySection" class="section space-y-8">
            <!-- Stats Cards - Weekly -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white dark:bg-card-dark rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-800 flex flex-col justify-between h-32 hover:border-gray-300 dark:hover:border-gray-600 transition-colors">
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Total Users</p>
                    <div class="flex items-center gap-4 mt-2">
                        <div class="p-3 rounded-full border-2 border-gray-200 dark:border-white/10">
                            <span class="material-icons-outlined text-4xl dark:text-white text-gray-700 font-light">person_outline</span>
                        </div>
                        <span class="text-3xl font-bold dark:text-white text-gray-800">4500</span>
                    </div>
                </div>
                <div class="bg-white dark:bg-card-dark rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-800 flex flex-col justify-between h-32 hover:border-gray-300 dark:hover:border-gray-600 transition-colors">
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Insomnia Cases</p>
                    <div class="flex items-center gap-4 mt-2">
                        <div class="p-3 rounded-full border-2 border-gray-200 dark:border-white/10">
                            <span class="material-icons-outlined text-4xl text-primary font-light">person_outline</span>
                        </div>
                        <span class="text-3xl font-bold dark:text-white text-gray-800">900</span>
                    </div>
                </div>
                <div class="bg-white dark:bg-card-dark rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-800 flex flex-col justify-between h-32 hover:border-gray-300 dark:hover:border-gray-600 transition-colors">
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Time to Sleep</p>
                    <div class="flex items-center gap-4 mt-2">
                        <div class="p-3 rounded-full border-2 border-gray-200 dark:border-white/10">
                            <span class="material-icons-outlined text-4xl dark:text-white text-gray-700 font-light">schedule</span>
                        </div>
                        <span class="text-3xl font-bold dark:text-white text-gray-800">90 min</span>
                    </div>
                </div>
                <div class="bg-white dark:bg-card-dark rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-800 flex flex-col justify-between h-32 hover:border-gray-300 dark:hover:border-gray-600 transition-colors">
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Average Sleep Time</p>
                    <div class="flex items-center gap-4 mt-2">
                        <div class="p-3 rounded-full border-2 border-gray-200 dark:border-white/10">
                            <span class="material-icons-outlined text-4xl dark:text-white text-gray-700 font-light">schedule</span>
                        </div>
                        <span class="text-3xl font-bold dark:text-white text-gray-800">5.2 h</span>
                    </div>
                </div>
            </div>

            <!-- Main Content - Weekly -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-white dark:bg-card-dark rounded-3xl p-6 shadow-sm border border-gray-200 dark:border-gray-800 relative overflow-hidden">
                    <div class="bg-gray-50 dark:bg-[#2E2F4F] rounded-2xl p-6 h-[500px] flex flex-col relative">
                        <div class="absolute top-4 right-4 z-10">
                            <button class="flex items-center gap-2 text-xs bg-white/80 dark:bg-black/20 px-3 py-1.5 rounded-md text-gray-600 dark:text-gray-300 hover:bg-white dark:hover:bg-white/20 transition backdrop-blur-sm border border-gray-200 dark:border-transparent">
                                12 Agustus - 18 Agustus 2023
                                <span class="material-icons-round text-sm">expand_more</span>
                            </button>
                        </div>
                        <h3 class="text-lg font-medium mb-8 text-gray-700 dark:text-gray-200">Users</h3>
                        <div class="flex-1 flex items-end justify-between px-2 sm:px-8 pb-8 gap-4">
                            <div class="absolute left-6 top-20 bottom-16 flex flex-col justify-between text-xs text-gray-400 font-light h-[350px]">
                                <span>2500</span>
                                <span>2000</span>
                                <span>1000</span>
                                <span>100</span>
                                <span>10</span>
                                <span>0</span>
                            </div>
                            <div class="w-full h-[350px] ml-8 flex items-end justify-around pb-2 border-b border-gray-200 dark:border-white/10">
                                <div class="flex flex-col items-center gap-3 w-1/7 group h-full justify-end">
                                    <div class="w-full max-w-[40px] bg-primary/40 rounded-t-sm h-[15%] relative group-hover:bg-primary/60 transition-all duration-300 bar-grow"></div>
                                    <span class="text-xs text-gray-400">22:00</span>
                                </div>
                                <div class="flex flex-col items-center gap-3 w-1/7 group h-full justify-end">
                                    <div class="w-full max-w-[40px] bg-primary/40 rounded-t-sm h-[8%] relative group-hover:bg-primary/60 transition-all duration-300 bar-grow" style="animation-delay: 0.1s;"></div>
                                    <span class="text-xs text-gray-400">23:00</span>
                                </div>
                                <div class="flex flex-col items-center gap-3 w-1/7 group h-full justify-end">
                                    <div class="w-full max-w-[40px] bg-primary rounded-t-sm h-[40%] relative group-hover:brightness-110 transition-all duration-300 shadow-[0_0_15px_rgba(235,83,83,0.3)] bar-grow" style="animation-delay: 0.2s;"></div>
                                    <span class="text-xs text-gray-400">00:00</span>
                                </div>
                                <div class="flex flex-col items-center gap-3 w-1/7 group h-full justify-end">
                                    <div class="w-full max-w-[40px] bg-primary rounded-t-sm h-[55%] relative group-hover:brightness-110 transition-all duration-300 shadow-[0_0_15px_rgba(235,83,83,0.3)] bar-grow" style="animation-delay: 0.3s;"></div>
                                    <span class="text-xs text-gray-400">01:00</span>
                                </div>
                                <div class="flex flex-col items-center gap-3 w-1/7 group h-full justify-end">
                                    <div class="w-full max-w-[40px] bg-primary rounded-t-sm h-[50%] relative group-hover:brightness-110 transition-all duration-300 shadow-[0_0_15px_rgba(235,83,83,0.3)] bar-grow" style="animation-delay: 0.4s;"></div>
                                    <span class="text-xs text-gray-400">02:00</span>
                                </div>
                                <div class="flex flex-col items-center gap-3 w-1/7 group h-full justify-end">
                                    <div class="w-full max-w-[40px] bg-primary/40 rounded-t-sm h-[30%] relative group-hover:bg-primary/60 transition-all duration-300 bar-grow" style="animation-delay: 0.5s;"></div>
                                    <span class="text-xs text-gray-400">03:00</span>
                                </div>
                                <div class="flex flex-col items-center gap-3 w-1/7 group h-full justify-end">
                                    <div class="w-full max-w-[40px] bg-primary/40 rounded-t-sm h-[25%] relative group-hover:bg-primary/60 transition-all duration-300 bar-grow" style="animation-delay: 0.6s;"></div>
                                    <span class="text-xs text-gray-400">04:00</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Alert Cards - Weekly -->
                <div class="bg-white dark:bg-card-dark rounded-3xl p-6 shadow-sm border border-gray-200 dark:border-gray-800 flex flex-col h-full">
                    <h2 class="text-xl font-bold mb-6 text-center text-gray-800 dark:text-white">Alert Insomnia Terbaru</h2>
                    <div class="space-y-4 overflow-y-auto pr-2 flex-1 max-h-[520px]">
                        @for ($i = 0; $i < 4; $i++)
                        <div class="bg-gray-50 dark:bg-input-dark/50 rounded-xl p-4 border border-gray-100 dark:border-white/5">
                            <div class="flex justify-between items-start mb-2">
                                <span class="text-[10px] text-gray-400 font-medium">{{ 15 - $i }} Agustus 2023</span>
                                <span class="text-[10px] text-gray-500 italic">{{ $i == 0 ? '15 menit yang lalu' : $i . ' hari yang lalu' }}</span>
                            </div>
                            <div class="flex items-start gap-3">
                                <div class="flex-shrink-0 mt-1">
                                    <span class="material-icons-outlined text-primary text-2xl">notifications_active</span>
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="text-lg">{{ $i % 2 == 0 ? '😁' : '😅' }}</span>
                                        <span class="text-xs text-gray-500 dark:text-gray-300">User ID #{{ 12388 + $i * 500 }}</span>
                                    </div>
                                    <div class="flex items-center gap-1 mb-2">
                                        <span class="material-icons-round text-primary text-xs">schedule</span>
                                        <div class="text-[10px] leading-tight text-gray-500 dark:text-gray-400">
                                            Average Durasi tidur<br/>
                                            <span class="text-gray-800 dark:text-white font-semibold">1 Jam {{ 35 - $i * 10 }} Menit</span>
                                        </div>
                                    </div>
                                    <p class="text-xs text-gray-700 dark:text-white font-medium bg-gray-100 dark:bg-white/5 p-2 rounded-lg border-l-2 border-primary">
                                        Tidak Tidur selama {{ 36 - $i * 5 }} jam terakhir
                                    </p>
                                </div>
                            </div>
                        </div>
                        @endfor
                    </div>
                </div>
            </div>
        </div>

        <!-- MONTHLY SECTION -->
        <div id="monthlySection" class="section space-y-8">
            <!-- Stats Cards - Monthly -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white dark:bg-surface-dark rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-700 hover:shadow-md transition-shadow">
                    <h3 class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-4">Total Users</h3>
                    <div class="flex items-center space-x-4">
                        <div class="p-2 rounded-lg border border-gray-200 dark:border-gray-600">
                            <span class="material-icons-outlined text-3xl text-gray-700 dark:text-gray-200">person_outline</span>
                        </div>
                        <span class="text-3xl font-bold text-gray-800 dark:text-white">3800</span>
                    </div>
                </div>
                <div class="bg-white dark:bg-surface-dark rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-700 hover:shadow-md transition-shadow">
                    <h3 class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-4">Insomnia Cases</h3>
                    <div class="flex items-center space-x-4">
                        <div class="p-2 rounded-lg border border-gray-200 dark:border-gray-600">
                            <span class="material-icons-outlined text-3xl text-primary">person_off</span>
                        </div>
                        <span class="text-3xl font-bold text-gray-800 dark:text-white">800</span>
                    </div>
                </div>
                <div class="bg-white dark:bg-surface-dark rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-700 hover:shadow-md transition-shadow">
                    <h3 class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-4">Time to Sleep</h3>
                    <div class="flex items-center space-x-4">
                        <div class="p-2 rounded-lg border border-gray-200 dark:border-gray-600">
                            <span class="material-icons-outlined text-3xl text-gray-700 dark:text-gray-200">schedule</span>
                        </div>
                        <span class="text-3xl font-bold text-gray-800 dark:text-white">140 min</span>
                    </div>
                </div>
                <div class="bg-white dark:bg-surface-dark rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-700 hover:shadow-md transition-shadow">
                    <h3 class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-4">Average Sleep Time</h3>
                    <div class="flex items-center space-x-4">
                        <div class="p-2 rounded-lg border border-gray-200 dark:border-gray-600">
                            <span class="material-icons-outlined text-3xl text-gray-700 dark:text-gray-200">watch_later</span>
                        </div>
                        <span class="text-3xl font-bold text-gray-800 dark:text-white">5.0 h</span>
                    </div>
                </div>
            </div>

            <!-- Main Content - Monthly -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-4">
                    <div class="bg-gray-100 dark:bg-[#2d2d44] rounded-2xl p-6 md:p-8 shadow-lg relative h-[600px] flex flex-col">
                        <div class="flex justify-between items-start mb-8">
                            <div></div>
                            <div class="relative">
                                <button class="flex items-center text-sm text-gray-600 dark:text-gray-300 bg-white dark:bg-[#3a3a52] hover:bg-gray-50 dark:hover:bg-[#4a4a66] px-3 py-1.5 rounded-lg transition-colors border border-gray-200 dark:border-transparent">
                                    Agustus 2023
                                    <span class="material-icons-outlined text-sm ml-1">arrow_drop_down</span>
                                </button>
                            </div>
                        </div>
                        <div class="flex flex-1 relative">
                            <div class="flex flex-col justify-between h-[85%] text-gray-500 dark:text-gray-400 text-sm pr-4 py-4 mb-8">
                                <span>Users</span>
                                <span>2500</span>
                                <span>2000</span>
                                <span>1000</span>
                                <span>100</span>
                                <span>10</span>
                                <span>0</span>
                            </div>
                            <div class="flex-1 flex items-end justify-between px-2 h-[85%] pb-4 mb-8 relative border-l border-b border-gray-300 dark:border-gray-600/30">
                                <div class="w-12 bg-primary/80 dark:bg-primary/70 rounded-t-sm hover:opacity-100 transition-all cursor-pointer h-[35%] relative group bar-grow">
                                    <div class="absolute -top-8 left-1/2 transform -translate-x-1/2 bg-gray-800 dark:bg-black text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity">950</div>
                                </div>
                                <div class="w-12 bg-primary/80 dark:bg-primary/70 rounded-t-sm hover:opacity-100 transition-all cursor-pointer h-[15%] relative group bar-grow" style="animation-delay: 0.1s;">
                                    <div class="absolute -top-8 left-1/2 transform -translate-x-1/2 bg-gray-800 dark:bg-black text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity">100</div>
                                </div>
                                <div class="w-12 bg-primary/80 dark:bg-primary/70 rounded-t-sm hover:opacity-100 transition-all cursor-pointer h-[35%] relative group bar-grow" style="animation-delay: 0.2s;">
                                    <div class="absolute -top-8 left-1/2 transform -translate-x-1/2 bg-gray-800 dark:bg-black text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity">980</div>
                                </div>
                                <div class="w-12 bg-primary rounded-t-sm hover:opacity-90 transition-all cursor-pointer h-[55%] shadow-[0_0_15px_rgba(239,68,68,0.5)] relative group bar-grow" style="animation-delay: 0.3s;">
                                    <div class="absolute -top-8 left-1/2 transform -translate-x-1/2 bg-gray-800 dark:bg-black text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity">2200</div>
                                </div>
                                <div class="w-12 bg-primary/90 rounded-t-sm hover:opacity-100 transition-all cursor-pointer h-[48%] relative group bar-grow" style="animation-delay: 0.4s;">
                                    <div class="absolute -top-8 left-1/2 transform -translate-x-1/2 bg-gray-800 dark:bg-black text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity">1900</div>
                                </div>
                                <div class="w-12 bg-primary/80 dark:bg-primary/70 rounded-t-sm hover:opacity-100 transition-all cursor-pointer h-[35%] relative group bar-grow" style="animation-delay: 0.5s;">
                                    <div class="absolute -top-8 left-1/2 transform -translate-x-1/2 bg-gray-800 dark:bg-black text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity">950</div>
                                </div>
                                <div class="w-12 bg-primary/80 dark:bg-primary/70 rounded-t-sm hover:opacity-100 transition-all cursor-pointer h-[28%] relative group bar-grow" style="animation-delay: 0.6s;">
                                    <div class="absolute -top-8 left-1/2 transform -translate-x-1/2 bg-gray-800 dark:bg-black text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity">800</div>
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-between pl-16 pr-2 text-gray-500 dark:text-gray-400 text-sm absolute bottom-8 left-0 right-0 px-12">
                            <span>22:00</span>
                            <span>23:00</span>
                            <span>00:00</span>
                            <span>01:00</span>
                            <span>02:00</span>
                            <span>03:00</span>
                            <span>04:00</span>
                        </div>
                    </div>
                </div>

                <!-- Alert Cards - Monthly -->
                <div class="lg:col-span-1 space-y-4">
                    <div class="bg-gray-200 dark:bg-[#1f1f33] rounded-lg p-3 text-center mb-4">
                        <h2 class="text-gray-800 dark:text-white font-bold text-lg tracking-wide">Alert Insomnia Terbaru</h2>
                    </div>
                    <div class="space-y-4 h-[600px] overflow-y-auto pr-2">
                        @for ($i = 0; $i < 4; $i++)
                        <div class="bg-gray-100 dark:bg-[#3b3b55] rounded-xl p-4 border-l-4 border-primary shadow-md">
                            <div class="flex justify-between items-center mb-3">
                                <span class="text-xs text-gray-500 dark:text-gray-400">{{ 10 + $i * 15 }} {{ $i < 2 ? 'September' : ($i < 3 ? 'Agustus' : 'Juli') }} 2023</span>
                                <span class="text-xs text-gray-500 dark:text-gray-400">{{ $i == 0 ? '30 menit yang lalu' : ($i * 17) . ' hari yang lalu' }}</span>
                            </div>
                            <div class="flex items-start space-x-3 mb-3">
                                <div class="mt-1">
                                    <span class="material-icons-outlined text-primary text-2xl {{ $i == 0 ? 'animate-pulse' : '' }}">{{ $i == 0 ? 'notifications_active' : 'notifications_none' }}</span>
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center space-x-2 mb-1">
                                        <span class="text-lg">😁</span>
                                        <span class="text-sm text-gray-600 dark:text-gray-200">User ID #{{ 12145 + $i * 5163 }}</span>
                                    </div>
                                    <div class="flex items-center space-x-2 text-xs text-gray-500 dark:text-gray-400">
                                        <span class="material-icons-outlined text-primary text-sm">alarm</span>
                                        <span>Average Durasi tidur <br/> <span class="text-gray-800 dark:text-white font-semibold">1 Jam {{ 30 + $i * 5 }} Menit</span></span>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-primary/10 rounded px-2 py-1 text-center">
                                <p class="text-xs text-gray-700 dark:text-white">Tidak Tidur selama {{ 29 + $i * 3 }} jam terakhir</p>
                            </div>
                        </div>
                        @endfor
                    </div>
                </div>
            </div>
        </div>

    </main>
        </div>
    </div>

    <script>
        // Dropdown toggle
        function toggleDropdown() {
            const menu = document.getElementById('dropdownMenu');
            menu.classList.toggle('hidden');
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            const btn = document.getElementById('dropdownBtn');
            const menu = document.getElementById('dropdownMenu');
            if (btn && menu && !btn.contains(e.target) && !menu.contains(e.target)) {
                menu.classList.add('hidden');
            }
        });

        // Show section function
        function showSection(section) {
            // Hide all sections
            document.querySelectorAll('.section').forEach(el => {
                el.classList.remove('active');
            });

            // Show selected section
            const sectionId = section + 'Section';
            document.getElementById(sectionId).classList.add('active');

            // Update dropdown label
            const labels = {
                'daily': 'Daily',
                'weekly': 'Weekly',
                'monthly': 'Monthly'
            };
            document.getElementById('dropdownLabel').textContent = labels[section];

            // Close dropdown
            document.getElementById('dropdownMenu').classList.add('hidden');
            
            // Re-trigger animations
            triggerAnimations(sectionId);
        }

        // Re-trigger animations when switching sections
        function triggerAnimations(sectionId) {
            const section = document.getElementById(sectionId);
            const bars = section.querySelectorAll('.bar-grow');
            
            bars.forEach(bar => {
                bar.style.animation = 'none';
                bar.offsetHeight; // Trigger reflow
                bar.style.animation = null;
            });
        }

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

        // Dark mode handling - default to dark
        document.documentElement.classList.add('dark');
    </script>
</body>
</html>
