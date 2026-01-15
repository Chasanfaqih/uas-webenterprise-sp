@extends('layouts.admin')

@section('title', 'Dashboard')

@push('styles')
<style>
    .bar-grow {
        animation: growUp 1s ease-out forwards;
        transform-origin: bottom;
        transform: scaleY(0);
    }
    @keyframes growUp {
        to { transform: scaleY(1); }
    }
</style>
@endpush

@section('content')
<div class="space-y-6 max-w-[1400px] mx-auto">
    <!-- Report Cards -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Daily Report -->
        <div class="bg-surface-light dark:bg-surface-dark p-6 rounded-xl shadow-lg border border-gray-100 dark:border-gray-800 flex flex-col h-[320px]">
            <div class="flex justify-between items-start mb-6">
                <h3 class="text-lg font-medium">Daily Report</h3>
                <div class="flex flex-col gap-1 text-[10px] text-gray-500 dark:text-gray-400">
                    <div class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-secondary"></span> Female</div>
                    <div class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-primary"></span> Male</div>
                </div>
            </div>
            <div class="flex-1 flex items-end justify-between gap-2 px-2 pb-2">
                <div class="flex flex-col justify-between h-full text-[10px] text-gray-400 pb-6 pr-2">
                    <span>2500</span><span>2000</span><span>1000</span><span>100</span><span>10</span><span>0</span>
                </div>
                @php $days = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min']; @endphp
                @php $femaleHeights = [60, 50, 45, 70, 62, 30, 35]; @endphp
                @php $maleHeights = [40, 65, 55, 75, 25, 50, 38]; @endphp
                @foreach($days as $index => $day)
                <div class="flex flex-col items-center justify-end h-full w-full gap-2">
                    <div class="flex gap-1 items-end h-full">
                        <div class="w-1.5 md:w-2 bg-secondary rounded-t-sm bar-grow" style="height: {{ $femaleHeights[$index] }}%"></div>
                        <div class="w-1.5 md:w-2 bg-primary rounded-t-sm bar-grow" style="height: {{ $maleHeights[$index] }}%; animation-delay: {{ $index * 0.05 }}s"></div>
                    </div>
                    <span class="text-[10px] text-gray-400">{{ $day }}</span>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Weekly Report -->
        <div class="bg-surface-light dark:bg-surface-dark p-6 rounded-xl shadow-lg border border-gray-100 dark:border-gray-800 flex flex-col h-[320px]">
            <div class="flex justify-between items-start mb-6">
                <h3 class="text-lg font-medium">Weekly Report</h3>
                <div class="flex flex-col gap-1 text-[10px] text-gray-500 dark:text-gray-400">
                    <div class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-secondary"></span> Female</div>
                    <div class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-primary"></span> Male</div>
                </div>
            </div>
            <div class="flex-1 flex items-end justify-between gap-6 px-4 pb-2">
                <div class="flex flex-col justify-between h-full text-[10px] text-gray-400 pb-6 pr-2">
                    <span>2500</span><span>2000</span><span>1000</span><span>100</span><span>10</span><span>0</span>
                </div>
                @php $weeklyFemale = [60, 55, 50, 75]; @endphp
                @php $weeklyMale = [45, 58, 62, 80]; @endphp
                @for($i = 1; $i <= 4; $i++)
                <div class="flex flex-col items-center justify-end h-full w-full gap-2">
                    <div class="flex gap-2 items-end h-full">
                        <div class="w-2 bg-secondary rounded-t-sm bar-grow" style="height: {{ $weeklyFemale[$i-1] }}%"></div>
                        <div class="w-2 bg-primary rounded-t-sm bar-grow" style="height: {{ $weeklyMale[$i-1] }}%"></div>
                    </div>
                    <span class="text-[10px] text-gray-400 {{ $i == 4 ? 'font-bold dark:text-gray-200' : '' }}">Week {{ $i }}</span>
                </div>
                @endfor
            </div>
        </div>

        <!-- Monthly Report -->
        <div class="bg-surface-light dark:bg-surface-dark p-6 rounded-xl shadow-lg border border-gray-100 dark:border-gray-800 flex flex-col h-[320px]">
            <div class="flex justify-between items-start mb-6">
                <h3 class="text-lg font-medium">Monthly Report</h3>
                <div class="flex flex-col gap-1 text-[10px] text-gray-500 dark:text-gray-400">
                    <div class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-secondary"></span> Female</div>
                    <div class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-primary"></span> Male</div>
                </div>
            </div>
            <div class="flex-1 flex items-end justify-between gap-1 px-1 pb-2">
                <div class="flex flex-col justify-between h-full text-[9px] text-gray-400 pb-6 pr-1">
                    <span>2.5k</span><span>2k</span><span>1k</span><span>100</span><span>10</span><span>0</span>
                </div>
                @php $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mai', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt']; @endphp
                @php $monthlyFemale = [60, 55, 45, 70, 50, 65, 40, 55, 50, 55]; @endphp
                @php $monthlyMale = [40, 65, 55, 75, 30, 20, 50, 54, 35, 52]; @endphp
                @foreach($months as $index => $month)
                <div class="flex flex-col items-center justify-end h-full w-full gap-2">
                    <div class="flex gap-0.5 items-end h-full">
                        <div class="w-1 bg-secondary" style="height: {{ $monthlyFemale[$index] }}%"></div>
                        <div class="w-1 bg-primary" style="height: {{ $monthlyMale[$index] }}%"></div>
                    </div>
                    <span class="text-[9px] text-gray-400">{{ $month }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-surface-light dark:bg-surface-dark p-6 rounded-xl shadow-lg border border-gray-100 dark:border-gray-800 flex items-center justify-between group hover:border-primary transition duration-300">
            <div class="flex flex-col gap-1">
                <span class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide">Total Users</span>
                <span class="text-3xl font-bold">4500</span>
            </div>
            <div class="p-3 bg-gray-100 dark:bg-input-dark rounded-full group-hover:bg-primary group-hover:text-white transition-colors duration-300">
                <span class="material-icons-outlined text-3xl">perm_identity</span>
            </div>
        </div>
        <div class="bg-surface-light dark:bg-surface-dark p-6 rounded-xl shadow-lg border border-gray-100 dark:border-gray-800 flex items-center justify-between group hover:border-secondary transition duration-300">
            <div class="flex flex-col gap-1">
                <span class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide">Female Users</span>
                <span class="text-3xl font-bold">2000</span>
            </div>
            <div class="p-3 bg-gray-100 dark:bg-input-dark rounded-full group-hover:bg-secondary group-hover:text-white transition-colors duration-300">
                <span class="material-icons-outlined text-3xl">female</span>
            </div>
        </div>
        <div class="bg-surface-light dark:bg-surface-dark p-6 rounded-xl shadow-lg border border-gray-100 dark:border-gray-800 flex items-center justify-between group hover:border-primary transition duration-300">
            <div class="flex flex-col gap-1">
                <span class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide">Male Users</span>
                <span class="text-3xl font-bold">2500</span>
            </div>
            <div class="p-3 bg-gray-100 dark:bg-input-dark rounded-full group-hover:bg-primary group-hover:text-white transition-colors duration-300">
                <span class="material-icons-outlined text-3xl">male</span>
            </div>
        </div>
        <div class="bg-surface-light dark:bg-surface-dark p-6 rounded-xl shadow-lg border border-gray-100 dark:border-gray-800 flex items-center justify-between group hover:border-green-400 transition duration-300">
            <div class="flex flex-col gap-1">
                <span class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide">Average Time</span>
                <span class="text-3xl font-bold">154.25</span>
            </div>
            <div class="p-3 bg-gray-100 dark:bg-input-dark rounded-full group-hover:bg-green-500 group-hover:text-white transition-colors duration-300">
                <span class="material-icons-outlined text-3xl">schedule</span>
            </div>
        </div>
    </div>

    <!-- Average Sleep Time Chart -->
    <div class="bg-surface-light dark:bg-surface-dark p-6 rounded-xl shadow-lg border border-gray-100 dark:border-gray-800">
        <div class="flex justify-between items-start mb-4">
            <h3 class="text-lg font-medium">Average Users Sleep Time</h3>
            <div class="flex items-center gap-4 text-xs text-gray-500 dark:text-gray-400">
                <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-secondary"></span> Female</div>
                <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-primary"></span> Male</div>
            </div>
        </div>
        <div class="relative w-full h-[300px] overflow-hidden">
            <!-- Y-axis labels -->
            <div class="absolute left-0 top-0 bottom-8 flex flex-col justify-between text-[10px] text-gray-500 w-8">
                <span>10j</span>
                <span>8j</span>
                <span>6j</span>
                <span>4j</span>
                <span>2j</span>
            </div>
            <!-- Grid lines -->
            <div class="absolute left-8 right-0 top-0 bottom-8 flex flex-col justify-between">
                <div class="border-b border-gray-200 dark:border-gray-700 w-full"></div>
                <div class="border-b border-gray-200 dark:border-gray-700 w-full"></div>
                <div class="border-b border-gray-200 dark:border-gray-700 w-full"></div>
                <div class="border-b border-gray-200 dark:border-gray-700 w-full"></div>
                <div class="border-b border-gray-200 dark:border-gray-700 w-full"></div>
            </div>
            <!-- X-axis labels -->
            <div class="absolute bottom-0 left-8 right-0 flex justify-between text-[10px] text-gray-400 px-4">
                <span>Jan 01</span>
                <span>Jan 02</span>
                <span>Jan 03</span>
                <span>Jan 04</span>
                <span>Jan 05</span>
                <span>Jan 06</span>
            </div>
            <!-- Line Chart SVG -->
            <svg class="absolute left-8 right-0 top-0 bottom-8" preserveAspectRatio="none" viewBox="0 0 1000 300">
                <polyline class="drop-shadow-md" fill="none" points="0,260 150,250 200,240 250,140 350,160 500,190 600,140 700,200 800,100 900,150 1000,100" stroke="#ec4899" stroke-width="2"></polyline>
                <polyline class="drop-shadow-md" fill="none" points="0,190 180,210 250,220 350,190 450,220 550,140 650,200 750,130 850,180 950,150 1000,140" stroke="#3b82f6" stroke-width="2"></polyline>
            </svg>
        </div>
        <div class="text-[9px] text-gray-400 mt-2 ml-8">Time (h)</div>
    </div>
</div>
@endsection
