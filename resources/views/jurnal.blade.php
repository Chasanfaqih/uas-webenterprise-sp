<!DOCTYPE html>
<html class="dark" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sleepy Panda - Jurnal Tidur Report</title>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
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
                        primary: "#C86B74",
                        secondary: "#ec4899",
                        "background-light": "#f3f4f6",
                        "background-dark": "#161b2e",
                        "surface-light": "#ffffff",
                        "surface-dark": "#1f243a",
                        "input-dark": "#2a304a",
                        "card-inner": "#232942",
                        "card-item": "#2C344E",
                        "card-dark": "#2D3055",
                        "navy-header": "#1A1D2D",
                        "chart-muted": "#A8555E",
                        "chart-active": "#EF5363",
                        "text-main-light": "#1F2937",
                        "text-main-dark": "#E2E2E7",
                        "text-muted-light": "#6B7280",
                        "text-muted-dark": "#9CA3AF",
                    },
                    borderRadius: {
                        DEFAULT: "0.75rem",
                        'xl': '1rem',
                        '2xl': '1.5rem',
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
        .graph-point {
            opacity: 0;
            animation: fadeIn 0.5s ease-out forwards;
        }
        .graph-line {
            stroke-dasharray: 2000;
            stroke-dashoffset: 2000;
            animation: drawLine 2s ease-out forwards;
        }
        @keyframes drawLine {
            to { stroke-dashoffset: 0; }
        }
        @keyframes fadeIn {
            to { opacity: 1; }
        }
        .section { display: none; }
        .section.active { display: block; }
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
<body class="bg-background-light dark:bg-background-dark text-gray-800 dark:text-gray-100 font-sans antialiased min-h-screen transition-colors duration-300">
    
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
                <a href="{{ route('jurnal') }}" class="sidebar-menu-item active flex items-center px-4 py-3 rounded-lg border border-primary text-white">
                    <span class="text-sm font-medium">Jurnal</span>
                </a>
                <a href="{{ route('insomnia') }}" class="sidebar-menu-item flex items-center px-4 py-3 rounded-lg border border-transparent text-gray-300 hover:text-white">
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
            <nav class="sticky top-0 z-50 bg-surface-light dark:bg-surface-dark border-b border-gray-200 dark:border-gray-800 px-6 py-4 shadow-sm">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 flex items-center justify-center">
                            <img src="{{ asset('images/panda-icon.png') }}" alt="Sleepy Panda" class="w-10 h-10 object-contain" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div class="w-10 h-10 bg-white rounded-full items-center justify-center overflow-hidden hidden">
                                <span class="text-2xl">🐼</span>
                            </div>
                        </div>
                        <span class="text-xl font-bold tracking-tight dark:text-white text-gray-900">Sleepy Panda</span>
                    </div>
                    <div class="hidden md:flex flex-1 max-w-md mx-8">
                        <div class="relative w-full">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                                <span class="material-icons-outlined text-gray-400">search</span>
                            </span>
                            <input class="w-full py-2.5 pl-10 pr-4 bg-gray-100 dark:bg-input-dark text-gray-900 dark:text-gray-200 rounded-full border-none focus:ring-2 focus:ring-primary placeholder-gray-400 transition-colors" placeholder="Search" type="text"/>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-gray-300 overflow-hidden border-2 border-transparent hover:border-primary transition cursor-pointer">
                                <img alt="User Profile" class="w-full h-full object-cover" src="https://ui-avatars.com/api/?name={{ Auth::user()->name ?? 'User' }}&background=6366f1&color=fff"/>
                            </div>
                            <span class="hidden sm:block text-sm font-medium dark:text-gray-200">Halo, {{ Auth::user()->name ?? 'User' }}</span>
                        </div>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="p-2 text-gray-500 dark:text-gray-300 hover:bg-red-100 dark:hover:bg-red-900/30 hover:text-red-600 rounded-full transition" title="Logout">
                                <span class="material-icons-outlined">logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </nav>

    <main class="p-6 max-w-[1600px] mx-auto min-h-[calc(100vh-100px)] flex flex-col items-center">
        <h1 class="text-3xl font-bold text-center text-gray-800 dark:text-white mb-8 mt-4">Jurnal Tidur Report</h1>
        
        <div class="w-full bg-white dark:bg-surface-dark rounded-3xl p-6 lg:p-10 relative shadow-2xl border border-gray-200 dark:border-gray-800">
            
            <!-- Dropdown Menu -->
            <div class="absolute top-6 right-6 lg:top-8 lg:right-10 z-20">
                <div class="relative inline-block text-left">
                    <button id="dropdownBtn" onclick="toggleDropdown()" class="flex items-center justify-between gap-3 w-[140px] bg-gray-100 dark:bg-card-item text-gray-700 dark:text-white px-4 py-2.5 rounded-lg text-sm font-semibold hover:bg-gray-200 dark:hover:bg-[#353b5a] transition shadow-sm" type="button">
                        <span id="dropdownLabel">Daily</span>
                        <span class="material-icons-outlined">expand_more</span>
                    </button>
                    <div id="dropdownMenu" class="hidden absolute right-0 mt-2 w-[140px] bg-white dark:bg-card-item divide-y divide-gray-100 dark:divide-gray-600 rounded-lg shadow-lg ring-1 ring-black ring-opacity-5 z-30">
                        <div class="py-1">
                            <a href="#" onclick="showSection('daily'); return false;" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-[#353b5a] transition">Daily</a>
                            <a href="#" onclick="showSection('weekly'); return false;" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-[#353b5a] transition">Weekly</a>
                            <a href="#" onclick="showSection('monthly'); return false;" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-[#353b5a] transition">Monthly</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- DAILY SECTION -->
            <div id="dailySection" class="section active mt-12">
                <div class="flex flex-col xl:flex-row gap-8">
                    <!-- Left Cards -->
                    <div class="w-full xl:w-[400px] flex flex-col gap-5 shrink-0">
                        <div class="bg-gray-50 dark:bg-card-item rounded-xl p-5 border border-gray-100 dark:border-[#363e5b] shadow-md hover:border-primary/50 transition duration-300">
                            <div class="text-center text-xs text-gray-500 dark:text-gray-300 mb-6 font-medium">12 Agustus 2023</div>
                            <div class="grid grid-cols-3 gap-2">
                                <div class="flex flex-col items-center gap-2">
                                    <div class="flex items-center gap-1.5">
                                        <span class="material-icons-outlined text-yellow-400 text-xl">sentiment_satisfied_alt</span>
                                        <span class="text-[10px] text-gray-500 dark:text-gray-400 font-medium">User</span>
                                    </div>
                                    <div class="text-sm font-bold text-gray-800 dark:text-white">1000</div>
                                </div>
                                <div class="flex flex-col items-center gap-2 border-l border-r border-gray-200 dark:border-gray-600 px-1">
                                    <div class="flex items-center gap-1.5">
                                        <span class="material-icons-outlined text-red-400 text-xl">alarm</span>
                                        <div class="flex flex-col">
                                            <span class="text-[9px] text-gray-500 dark:text-gray-400 leading-none">Average</span>
                                            <span class="text-[9px] text-gray-500 dark:text-gray-400 leading-none">Durasi tidur</span>
                                        </div>
                                    </div>
                                    <div class="text-[11px] font-bold text-gray-800 dark:text-white text-center">7 jam 2 menit</div>
                                </div>
                                <div class="flex flex-col items-center gap-2">
                                    <div class="flex items-center gap-1.5">
                                        <span class="material-icons-outlined text-yellow-500 text-xl">star</span>
                                        <div class="flex flex-col">
                                            <span class="text-[9px] text-gray-500 dark:text-gray-400 leading-none">Average</span>
                                            <span class="text-[9px] text-gray-500 dark:text-gray-400 leading-none">Waktu tidur</span>
                                        </div>
                                    </div>
                                    <div class="text-[11px] font-bold text-gray-800 dark:text-white">21:30 - 06:10</div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 dark:bg-card-item rounded-xl p-5 border border-gray-100 dark:border-[#363e5b] shadow-md hover:border-primary/50 transition duration-300 opacity-90">
                            <div class="text-center text-xs text-gray-500 dark:text-gray-300 mb-6 font-medium">11 Agustus 2023</div>
                            <div class="grid grid-cols-3 gap-2">
                                <div class="flex flex-col items-center gap-2">
                                    <div class="flex items-center gap-1.5">
                                        <span class="material-icons-outlined text-yellow-400 text-xl">sentiment_satisfied_alt</span>
                                        <span class="text-[10px] text-gray-500 dark:text-gray-400 font-medium">User</span>
                                    </div>
                                    <div class="text-sm font-bold text-gray-800 dark:text-white">950</div>
                                </div>
                                <div class="flex flex-col items-center gap-2 border-l border-r border-gray-200 dark:border-gray-600 px-1">
                                    <div class="flex items-center gap-1.5">
                                        <span class="material-icons-outlined text-red-400 text-xl">alarm</span>
                                        <div class="flex flex-col">
                                            <span class="text-[9px] text-gray-500 dark:text-gray-400 leading-none">Average</span>
                                            <span class="text-[9px] text-gray-500 dark:text-gray-400 leading-none">Durasi tidur</span>
                                        </div>
                                    </div>
                                    <div class="text-[11px] font-bold text-gray-800 dark:text-white text-center">6 jam 45 menit</div>
                                </div>
                                <div class="flex flex-col items-center gap-2">
                                    <div class="flex items-center gap-1.5">
                                        <span class="material-icons-outlined text-yellow-500 text-xl">star</span>
                                        <div class="flex flex-col">
                                            <span class="text-[9px] text-gray-500 dark:text-gray-400 leading-none">Average</span>
                                            <span class="text-[9px] text-gray-500 dark:text-gray-400 leading-none">Waktu tidur</span>
                                        </div>
                                    </div>
                                    <div class="text-[11px] font-bold text-gray-800 dark:text-white">22:00 - 06:45</div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 dark:bg-card-item rounded-xl p-5 border border-gray-100 dark:border-[#363e5b] shadow-md hover:border-primary/50 transition duration-300 opacity-80">
                            <div class="text-center text-xs text-gray-500 dark:text-gray-300 mb-6 font-medium">10 Agustus 2023</div>
                            <div class="grid grid-cols-3 gap-2">
                                <div class="flex flex-col items-center gap-2">
                                    <div class="flex items-center gap-1.5">
                                        <span class="material-icons-outlined text-yellow-400 text-xl">sentiment_satisfied_alt</span>
                                        <span class="text-[10px] text-gray-500 dark:text-gray-400 font-medium">User</span>
                                    </div>
                                    <div class="text-sm font-bold text-gray-800 dark:text-white">920</div>
                                </div>
                                <div class="flex flex-col items-center gap-2 border-l border-r border-gray-200 dark:border-gray-600 px-1">
                                    <div class="flex items-center gap-1.5">
                                        <span class="material-icons-outlined text-red-400 text-xl">alarm</span>
                                        <div class="flex flex-col">
                                            <span class="text-[9px] text-gray-500 dark:text-gray-400 leading-none">Average</span>
                                            <span class="text-[9px] text-gray-500 dark:text-gray-400 leading-none">Durasi tidur</span>
                                        </div>
                                    </div>
                                    <div class="text-[11px] font-bold text-gray-800 dark:text-white text-center">7 jam 15 menit</div>
                                </div>
                                <div class="flex flex-col items-center gap-2">
                                    <div class="flex items-center gap-1.5">
                                        <span class="material-icons-outlined text-yellow-500 text-xl">star</span>
                                        <div class="flex flex-col">
                                            <span class="text-[9px] text-gray-500 dark:text-gray-400 leading-none">Average</span>
                                            <span class="text-[9px] text-gray-500 dark:text-gray-400 leading-none">Waktu tidur</span>
                                        </div>
                                    </div>
                                    <div class="text-[11px] font-bold text-gray-800 dark:text-white">21:45 - 05:00</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Right Chart -->
                    <div class="flex-1 bg-gray-50 dark:bg-card-inner rounded-xl p-6 lg:p-8 border border-gray-100 dark:border-[#2e3552] flex flex-col relative min-h-[450px] shadow-lg">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-2xl text-gray-800 dark:text-gray-200 font-normal">Users</h3>
                            <button class="flex items-center gap-2 bg-gray-200 dark:bg-card-item text-xs text-gray-700 dark:text-white px-3 py-1.5 rounded text-sm font-medium hover:bg-gray-300 dark:hover:bg-[#353b5a] transition">
                                12 Agustus 2023
                                <span class="material-icons-outlined text-sm">expand_more</span>
                            </button>
                        </div>
                        <div class="flex-1 flex gap-6">
                            <div class="flex flex-col justify-between text-xl lg:text-2xl text-gray-400 dark:text-gray-300 font-light py-8 h-[380px] select-none">
                                <span>2500</span>
                                <span>2000</span>
                                <span>1000</span>
                                <span>100</span>
                                <span>10</span>
                                <span>0</span>
                            </div>
                            <div class="flex-1 relative h-[380px]">
                                <svg class="w-full h-full overflow-visible" preserveAspectRatio="none" viewBox="0 0 800 380">
                                    <filter height="140%" id="shadow" width="140%" x="-20%" y="-20%">
                                        <feDropShadow dx="0" dy="4" flood-color="#000" flood-opacity="0.3" stdDeviation="4"></feDropShadow>
                                    </filter>
                                    <polyline class="graph-line" fill="none" filter="url(#shadow)" points="20,380 120,170 200,228 350,228 480,310 600,228 780,50" stroke="#FACC15" stroke-width="2.5"></polyline>
                                    <circle class="graph-point" cx="20" cy="380" fill="white" r="5" style="animation-delay: 0.1s"></circle>
                                    <circle class="graph-point" cx="120" cy="170" fill="white" r="5" style="animation-delay: 0.3s"></circle>
                                    <circle class="graph-point" cx="200" cy="228" fill="white" r="5" style="animation-delay: 0.5s"></circle>
                                    <circle class="graph-point" cx="350" cy="228" fill="white" r="5" style="animation-delay: 0.7s"></circle>
                                    <circle class="graph-point" cx="480" cy="310" fill="white" r="5" style="animation-delay: 0.9s"></circle>
                                    <circle class="graph-point" cx="600" cy="228" fill="white" r="5" style="animation-delay: 1.1s"></circle>
                                    <circle class="graph-point" cx="780" cy="50" fill="white" r="5" style="animation-delay: 1.3s"></circle>
                                </svg>
                                <div class="absolute bottom-[-25px] left-0 w-full flex justify-between text-xs text-gray-500 dark:text-gray-400 pl-4 pr-0 font-medium select-none">
                                    <span>0j</span>
                                    <span class="pl-12">2j</span>
                                    <span class="pl-8">4j</span>
                                    <span class="pl-4">6j</span>
                                    <span>8j</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- WEEKLY SECTION -->
            <div id="weeklySection" class="section mt-12">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                    <!-- Left Stats Card -->
                    <div class="lg:col-span-4 bg-gray-100 dark:bg-[#323652] rounded-xl px-6 py-8 flex flex-col relative overflow-hidden shadow-inner">
                        <div class="text-center w-full mb-12">
                            <h3 class="text-lg font-medium dark:text-white text-gray-800">1 Juni - 7 Juni 2023</h3>
                        </div>
                        <div class="flex flex-row items-center justify-between h-full w-full">
                            <div class="flex flex-row items-center gap-3">
                                <span class="text-4xl drop-shadow-md">😁</span>
                                <div class="flex flex-col">
                                    <span class="text-sm font-medium text-gray-600 dark:text-gray-300">User</span>
                                    <span class="text-2xl font-bold dark:text-white text-gray-800">4000</span>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-x-6 gap-y-10 pl-4">
                                <div class="flex flex-row items-start gap-2">
                                    <span class="text-2xl mt-0.5">⏰</span>
                                    <div class="flex flex-col">
                                        <span class="text-[10px] text-gray-500 dark:text-gray-300 leading-tight">Average<br/>Durasi tidur</span>
                                        <span class="text-xs font-semibold dark:text-white text-gray-800 mt-0.5">8 jam 2 menit</span>
                                    </div>
                                </div>
                                <div class="flex flex-row items-start gap-2">
                                    <span class="text-2xl mt-0.5">🌟</span>
                                    <div class="flex flex-col">
                                        <span class="text-[10px] text-gray-500 dark:text-gray-300 leading-tight">Total<br/>Durasi tidur</span>
                                        <span class="text-xs font-semibold dark:text-white text-gray-800 mt-0.5">60 jam 51 menit</span>
                                    </div>
                                </div>
                                <div class="flex flex-row items-start gap-2">
                                    <span class="text-2xl mt-0.5">🛌</span>
                                    <div class="flex flex-col">
                                        <span class="text-[10px] text-gray-500 dark:text-gray-300 leading-tight">Average<br/>Mulai tidur</span>
                                        <span class="text-xs font-semibold dark:text-white text-gray-800 mt-0.5">21:08</span>
                                    </div>
                                </div>
                                <div class="flex flex-row items-start gap-2">
                                    <span class="text-2xl mt-0.5">🌞</span>
                                    <div class="flex flex-col">
                                        <span class="text-[10px] text-gray-500 dark:text-gray-300 leading-tight">Average<br/>Bangun tidur</span>
                                        <span class="text-xs font-semibold dark:text-white text-gray-800 mt-0.5">06:30</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Right Bar Chart -->
                    <div class="lg:col-span-8 bg-gray-100 dark:bg-[#323652] rounded-xl p-6 relative shadow-inner">
                        <div class="absolute top-4 right-4">
                            <button class="flex items-center text-xs font-medium text-gray-500 dark:text-gray-300 bg-white dark:bg-[#2A2E45] px-3 py-1.5 rounded-md shadow-sm hover:bg-gray-50 dark:hover:bg-[#3E4460]">
                                1 Juni - 7 Juni 2023
                                <span class="material-icons-outlined text-sm ml-1">arrow_drop_down</span>
                            </button>
                        </div>
                        <div class="h-80 w-full mt-10 flex items-end justify-between px-2 md:px-8 pb-2 relative">
                            <div class="absolute left-0 top-0 bottom-8 w-8 flex flex-col justify-between text-right text-xs text-gray-400 dark:text-gray-400 py-2">
                                <span>10j</span>
                                <span>8j</span>
                                <span>6j</span>
                                <span>4j</span>
                                <span>2j</span>
                                <span>0j</span>
                            </div>
                            <div class="flex-1 ml-10 h-full flex items-end justify-between gap-2 md:gap-4 relative border-l border-b border-gray-300 dark:border-gray-600/50">
                                <div class="absolute w-full h-full pointer-events-none flex flex-col justify-between py-2 opacity-10">
                                    <div class="w-full border-t border-white"></div>
                                    <div class="w-full border-t border-white"></div>
                                    <div class="w-full border-t border-white"></div>
                                    <div class="w-full border-t border-white"></div>
                                    <div class="w-full border-t border-white"></div>
                                    <div class="w-full border-t border-white"></div>
                                </div>
                                <div class="group flex flex-col items-center flex-1 h-full justify-end">
                                    <div class="w-full max-w-[40px] bg-chart-muted rounded-t-md relative group-hover:opacity-80 transition-all duration-300 bar-grow" style="height: 45%;">
                                        <div class="absolute -top-8 left-1/2 transform -translate-x-1/2 bg-black text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">4.5h</div>
                                    </div>
                                    <span class="text-xs text-gray-500 dark:text-gray-400 mt-3">Sun</span>
                                </div>
                                <div class="group flex flex-col items-center flex-1 h-full justify-end">
                                    <div class="w-full max-w-[40px] bg-chart-muted rounded-t-md relative group-hover:opacity-80 transition-all duration-300 bar-grow" style="height: 60%; animation-delay: 0.1s;">
                                        <div class="absolute -top-8 left-1/2 transform -translate-x-1/2 bg-black text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">6h</div>
                                    </div>
                                    <span class="text-xs text-gray-500 dark:text-gray-400 mt-3">Mon</span>
                                </div>
                                <div class="group flex flex-col items-center flex-1 h-full justify-end">
                                    <div class="w-full max-w-[40px] bg-chart-muted rounded-t-md relative group-hover:opacity-80 transition-all duration-300 bar-grow" style="height: 38%; animation-delay: 0.2s;">
                                        <div class="absolute -top-8 left-1/2 transform -translate-x-1/2 bg-black text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">3.8h</div>
                                    </div>
                                    <span class="text-xs text-gray-500 dark:text-gray-400 mt-3">Tue</span>
                                </div>
                                <div class="group flex flex-col items-center flex-1 h-full justify-end">
                                    <div class="w-full max-w-[40px] bg-chart-active shadow-[0_0_15px_rgba(239,83,99,0.4)] rounded-t-md relative group-hover:scale-105 transition-all duration-300 bar-grow" style="height: 75%; animation-delay: 0.3s;">
                                        <div class="absolute -top-8 left-1/2 transform -translate-x-1/2 bg-white text-primary text-[10px] px-2 py-1 rounded shadow-sm opacity-100 font-bold whitespace-nowrap">7.5h</div>
                                    </div>
                                    <span class="text-xs font-bold text-gray-800 dark:text-white mt-3">Wed</span>
                                </div>
                                <div class="group flex flex-col items-center flex-1 h-full justify-end">
                                    <div class="w-full max-w-[40px] bg-chart-muted rounded-t-md relative group-hover:opacity-80 transition-all duration-300 bar-grow" style="height: 60%; animation-delay: 0.4s;">
                                        <div class="absolute -top-8 left-1/2 transform -translate-x-1/2 bg-black text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">6h</div>
                                    </div>
                                    <span class="text-xs text-gray-500 dark:text-gray-400 mt-3">Thu</span>
                                </div>
                                <div class="group flex flex-col items-center flex-1 h-full justify-end">
                                    <div class="w-full max-w-[40px] bg-chart-muted rounded-t-md relative group-hover:opacity-80 transition-all duration-300 bar-grow" style="height: 60%; animation-delay: 0.5s;">
                                        <div class="absolute -top-8 left-1/2 transform -translate-x-1/2 bg-black text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">6h</div>
                                    </div>
                                    <span class="text-xs text-gray-500 dark:text-gray-400 mt-3">Fri</span>
                                </div>
                                <div class="group flex flex-col items-center flex-1 h-full justify-end">
                                    <div class="w-full max-w-[40px] bg-chart-muted rounded-t-md relative group-hover:opacity-80 transition-all duration-300 bar-grow" style="height: 33%; animation-delay: 0.6s;">
                                        <div class="absolute -top-8 left-1/2 transform -translate-x-1/2 bg-black text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">3.3h</div>
                                    </div>
                                    <span class="text-xs text-gray-500 dark:text-gray-400 mt-3">Sat</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- MONTHLY SECTION -->
            <div id="monthlySection" class="section mt-12">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                    <!-- Left Monthly Cards -->
                    <div class="lg:col-span-5 flex flex-col gap-6">
                        <div class="bg-gray-100 dark:bg-card-dark rounded-xl p-6 shadow-sm">
                            <div class="text-center mb-6">
                                <h3 class="text-sm font-semibold text-gray-800 dark:text-white">Juni 2023</h3>
                            </div>
                            <div class="flex items-center">
                                <div class="w-1/3 flex flex-col items-center justify-center border-r border-gray-300 dark:border-gray-600 pr-4">
                                    <div class="text-4xl mb-1">😄</div>
                                    <span class="text-xs text-gray-500 dark:text-gray-400 font-medium">User</span>
                                    <span class="text-lg font-bold dark:text-white text-gray-800">5000</span>
                                </div>
                                <div class="w-2/3 pl-6 grid grid-cols-2 gap-y-6 gap-x-2">
                                    <div class="flex items-start gap-2">
                                        <span class="material-symbols-rounded text-red-400 text-lg mt-0.5">schedule</span>
                                        <div class="flex flex-col">
                                            <span class="text-[10px] leading-tight text-gray-500 dark:text-gray-400">Average<br/>Durasi tidur</span>
                                            <span class="text-xs font-bold mt-1 dark:text-white text-gray-800">8 jam 2 menit</span>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-2">
                                        <span class="material-symbols-rounded text-yellow-400 text-lg mt-0.5">star</span>
                                        <div class="flex flex-col">
                                            <span class="text-[10px] leading-tight text-gray-500 dark:text-gray-400">Total<br/>Durasi tidur</span>
                                            <span class="text-xs font-bold mt-1 dark:text-white text-gray-800">60 jam 51 menit</span>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-2">
                                        <span class="material-symbols-rounded text-blue-400 text-lg mt-0.5">bed</span>
                                        <div class="flex flex-col">
                                            <span class="text-[10px] leading-tight text-gray-500 dark:text-gray-400">Average<br/>Mulai tidur</span>
                                            <span class="text-xs font-bold mt-1 dark:text-white text-gray-800">21:58</span>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-2">
                                        <span class="material-symbols-rounded text-orange-400 text-lg mt-0.5">wb_sunny</span>
                                        <div class="flex flex-col">
                                            <span class="text-[10px] leading-tight text-gray-500 dark:text-gray-400">Average<br/>Bangun tidur</span>
                                            <span class="text-xs font-bold mt-1 dark:text-white text-gray-800">07:10</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-100 dark:bg-card-dark rounded-xl p-6 shadow-sm">
                            <div class="text-center mb-6">
                                <h3 class="text-sm font-semibold text-gray-800 dark:text-white">Mei 2023</h3>
                            </div>
                            <div class="flex items-center">
                                <div class="w-1/3 flex flex-col items-center justify-center border-r border-gray-300 dark:border-gray-600 pr-4">
                                    <div class="text-4xl mb-1">😁</div>
                                    <span class="text-xs text-gray-500 dark:text-gray-400 font-medium">User</span>
                                    <span class="text-lg font-bold dark:text-white text-gray-800">8000</span>
                                </div>
                                <div class="w-2/3 pl-6 grid grid-cols-2 gap-y-6 gap-x-2">
                                    <div class="flex items-start gap-2">
                                        <span class="material-symbols-rounded text-red-400 text-lg mt-0.5">schedule</span>
                                        <div class="flex flex-col">
                                            <span class="text-[10px] leading-tight text-gray-500 dark:text-gray-400">Average<br/>Durasi tidur</span>
                                            <span class="text-xs font-bold mt-1 dark:text-white text-gray-800">7 jam 35 menit</span>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-2">
                                        <span class="material-symbols-rounded text-yellow-400 text-lg mt-0.5">star</span>
                                        <div class="flex flex-col">
                                            <span class="text-[10px] leading-tight text-gray-500 dark:text-gray-400">Total<br/>Durasi tidur</span>
                                            <span class="text-xs font-bold mt-1 dark:text-white text-gray-800">63 jam 18 menit</span>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-2">
                                        <span class="material-symbols-rounded text-blue-400 text-lg mt-0.5">bed</span>
                                        <div class="flex flex-col">
                                            <span class="text-[10px] leading-tight text-gray-500 dark:text-gray-400">Average<br/>Mulai tidur</span>
                                            <span class="text-xs font-bold mt-1 dark:text-white text-gray-800">22:48</span>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-2">
                                        <span class="material-symbols-rounded text-orange-400 text-lg mt-0.5">wb_sunny</span>
                                        <div class="flex flex-col">
                                            <span class="text-[10px] leading-tight text-gray-500 dark:text-gray-400">Average<br/>Bangun tidur</span>
                                            <span class="text-xs font-bold mt-1 dark:text-white text-gray-800">06:40</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Right Bar Chart -->
                    <div class="lg:col-span-7 flex flex-col h-full mt-8 lg:mt-0 relative">
                        <div class="absolute top-0 right-0 z-10">
                            <div class="relative inline-block text-left">
                                <button class="bg-transparent text-gray-700 dark:text-white px-3 py-1 text-xs font-medium flex items-center gap-1 hover:text-primary transition">
                                    Juni 2023
                                    <span class="material-symbols-rounded text-base">arrow_drop_down</span>
                                </button>
                            </div>
                        </div>
                        <div class="flex-grow flex items-end pt-12 pb-2 pl-2">
                            <div class="flex flex-col justify-between h-full text-xs text-gray-500 dark:text-gray-400 pr-4 pb-8" style="height: 300px;">
                                <span>10j</span>
                                <span>8j</span>
                                <span>6j</span>
                                <span>4j</span>
                                <span>2j</span>
                                <span>0j</span>
                            </div>
                            <div class="flex-grow flex items-end justify-around border-l border-b border-gray-300 dark:border-gray-600 relative" style="height: 300px;">
                                <div class="absolute inset-0 flex flex-col justify-between pointer-events-none opacity-10">
                                    <div class="w-full h-px bg-white"></div>
                                    <div class="w-full h-px bg-white"></div>
                                    <div class="w-full h-px bg-white"></div>
                                    <div class="w-full h-px bg-white"></div>
                                    <div class="w-full h-px bg-white"></div>
                                    <div class="w-full h-px bg-transparent"></div> 
                                </div>
                                <div class="flex flex-col items-center gap-2 group w-12 sm:w-16">
                                    <div class="w-full bg-primary rounded-t-sm transition-all duration-500 hover:opacity-80 relative bar-grow" style="height: 150px;">
                                        <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-white text-black text-[10px] py-1 px-2 rounded opacity-0 group-hover:opacity-100 transition shadow-md whitespace-nowrap pointer-events-none">
                                            5.2 Jam
                                        </div>
                                    </div>
                                    <span class="text-xs text-gray-500 dark:text-gray-400">Week 1</span>
                                </div>
                                <div class="flex flex-col items-center gap-2 group w-12 sm:w-16">
                                    <div class="w-full bg-primary rounded-t-sm transition-all duration-500 hover:opacity-80 relative bar-grow" style="height: 120px; animation-delay: 0.15s;">
                                        <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-white text-black text-[10px] py-1 px-2 rounded opacity-0 group-hover:opacity-100 transition shadow-md whitespace-nowrap pointer-events-none">
                                            4.1 Jam
                                        </div>
                                    </div>
                                    <span class="text-xs text-gray-500 dark:text-gray-400">Week 2</span>
                                </div>
                                <div class="flex flex-col items-center gap-2 group w-12 sm:w-16">
                                    <div class="w-full bg-primary rounded-t-sm transition-all duration-500 hover:opacity-80 relative bar-grow" style="height: 200px; animation-delay: 0.3s;">
                                        <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-white text-black text-[10px] py-1 px-2 rounded opacity-0 group-hover:opacity-100 transition shadow-md whitespace-nowrap pointer-events-none">
                                            7.8 Jam
                                        </div>
                                    </div>
                                    <span class="text-xs text-gray-500 dark:text-gray-400">Week 3</span>
                                </div>
                                <div class="flex flex-col items-center gap-2 group w-12 sm:w-16">
                                    <div class="w-full bg-primary rounded-t-sm transition-all duration-500 hover:opacity-80 relative bar-grow" style="height: 200px; animation-delay: 0.45s;">
                                        <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-white text-black text-[10px] py-1 px-2 rounded opacity-0 group-hover:opacity-100 transition shadow-md whitespace-nowrap pointer-events-none">
                                            7.9 Jam
                                        </div>
                                    </div>
                                    <span class="text-xs text-gray-500 dark:text-gray-400">Week 4</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </main>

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
            if (!btn.contains(e.target) && !menu.contains(e.target)) {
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
            
            // Re-trigger animations for the newly shown section
            triggerAnimations(sectionId);
        }

        // Re-trigger animations when switching sections
        function triggerAnimations(sectionId) {
            const section = document.getElementById(sectionId);
            const bars = section.querySelectorAll('.bar-grow');
            const points = section.querySelectorAll('.graph-point');
            const lines = section.querySelectorAll('.graph-line');
            
            bars.forEach(bar => {
                bar.style.animation = 'none';
                bar.offsetHeight; // Trigger reflow
                bar.style.animation = null;
            });
            
            points.forEach(point => {
                point.style.animation = 'none';
                point.offsetHeight;
                point.style.animation = null;
            });
            
            lines.forEach(line => {
                line.style.animation = 'none';
                line.offsetHeight;
                line.style.animation = null;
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

        // Dark mode handling
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.add('dark'); // Default to dark mode
        }
    </script>
        </div>
    </div>
</body>
</html>
