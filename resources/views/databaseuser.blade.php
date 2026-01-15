@extends('layouts.admin')

@section('title', 'Database User')

@section('content')
<div class="space-y-8 max-w-[1400px] mx-auto">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-surface-light dark:bg-surface-dark p-6 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700/50 flex flex-col justify-between h-32 relative overflow-hidden group hover:scale-[1.02] transition-transform">
            <h3 class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Total Users</h3>
            <div class="flex items-end gap-3 mt-2">
                <span class="material-icons-outlined text-4xl text-gray-400 dark:text-gray-500 font-light">perm_identity</span>
                <span class="text-3xl font-bold">4500</span>
            </div>
            <div class="absolute -right-4 -bottom-4 w-16 h-16 bg-primary/10 rounded-full blur-xl group-hover:bg-primary/20 transition-colors"></div>
        </div>
        <div class="bg-surface-light dark:bg-surface-dark p-6 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700/50 flex flex-col justify-between h-32 relative overflow-hidden group hover:scale-[1.02] transition-transform">
            <h3 class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Active Users</h3>
            <div class="flex items-end gap-3 mt-2">
                <span class="material-icons-outlined text-4xl text-gray-400 dark:text-gray-500 font-light">person</span>
                <span class="text-3xl font-bold">3500</span>
            </div>
            <div class="absolute -right-4 -bottom-4 w-16 h-16 bg-green-500/10 rounded-full blur-xl group-hover:bg-green-500/20 transition-colors"></div>
        </div>
        <div class="bg-surface-light dark:bg-surface-dark p-6 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700/50 flex flex-col justify-between h-32 relative overflow-hidden group hover:scale-[1.02] transition-transform">
            <h3 class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">New Users</h3>
            <div class="flex items-end gap-3 mt-2">
                <span class="material-icons-outlined text-4xl text-gray-400 dark:text-gray-500 font-light">person_add</span>
                <span class="text-3xl font-bold">500</span>
            </div>
            <div class="absolute -right-4 -bottom-4 w-16 h-16 bg-blue-500/10 rounded-full blur-xl group-hover:bg-blue-500/20 transition-colors"></div>
        </div>
        <div class="bg-surface-light dark:bg-surface-dark p-6 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700/50 flex flex-col justify-between h-32 relative overflow-hidden group hover:scale-[1.02] transition-transform">
            <h3 class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Inactive Users</h3>
            <div class="flex items-end gap-3 mt-2">
                <span class="material-icons-outlined text-4xl text-gray-400 dark:text-gray-500 font-light">person_off</span>
                <span class="text-3xl font-bold">500</span>
            </div>
            <div class="absolute -right-4 -bottom-4 w-16 h-16 bg-red-500/10 rounded-full blur-xl group-hover:bg-red-500/20 transition-colors"></div>
        </div>
    </div>

    <!-- User Table -->
    <div class="bg-surface-light dark:bg-surface-dark rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700/50 overflow-hidden flex flex-col min-h-[500px]">
        <!-- Table Header -->
        <div class="p-6 border-b border-gray-200 dark:border-gray-700 flex flex-col md:flex-row gap-4 items-center justify-between">
            <div class="relative w-full md:w-1/2 lg:w-1/3">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <span class="material-icons-outlined text-gray-400">search</span>
                </span>
                <input class="block w-full pl-10 pr-3 py-2.5 border border-gray-200 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-background-dark/50 text-sm placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary/50 transition-all" placeholder="Search by name, email, or ID" type="text"/>
            </div>
            <div class="flex items-center gap-3 w-full md:w-auto">
                <button class="flex-1 md:flex-none flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-background-dark/50 transition-colors text-sm font-medium">
                    <span class="material-icons-outlined text-lg">filter_list</span>
                    Sort by
                </button>
                <button class="flex-1 md:flex-none flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-background-dark/50 transition-colors text-sm font-medium">
                    <span class="material-icons-outlined text-lg">refresh</span>
                    Refresh
                </button>
            </div>
        </div>

        <!-- Table Content -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 dark:bg-surface-dark/50 border-b border-gray-200 dark:border-gray-700 text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400 font-semibold">
                        <th class="px-6 py-4">User</th>
                        <th class="px-6 py-4">Contact</th>
                        <th class="px-6 py-4">Sleep Status</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Last Active</th>
                        <th class="px-6 py-4">History</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @php
                    $users = [
                        ['name' => 'Alfonso de', 'id' => '418230', 'email' => 'Alfonso.de@gmail.com', 'phone' => '+62123456789', 'avgSleep' => '7.2h', 'quality' => '85%', 'status' => 'Active', 'date' => '2024-02-01', 'time' => '14:30'],
                        ['name' => 'Alfonso de', 'id' => '418230', 'email' => 'Alfonso.de@gmail.com', 'phone' => '+62123456789', 'avgSleep' => '1.2h', 'quality' => '20%', 'status' => 'Not Active', 'date' => '2024-02-01', 'time' => '14:30'],
                    ];
                    @endphp
                    @foreach($users as $user)
                    <tr class="hover:bg-gray-50 dark:hover:bg-white/5 transition-colors group">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-4">
                                <div class="p-2 rounded-full bg-gray-200 dark:bg-gray-700 text-gray-500 dark:text-gray-300">
                                    <span class="material-icons-outlined text-2xl">account_circle</span>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-900 dark:text-white">{{ $user['name'] }}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">ID #{{ $user['id'] }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-col gap-1 text-sm">
                                <div class="flex items-center gap-2 text-gray-600 dark:text-gray-300">
                                    <span class="material-icons-outlined text-sm">email</span>
                                    {{ $user['email'] }}
                                </div>
                                <div class="flex items-center gap-2 text-gray-500 dark:text-gray-400 text-xs">
                                    <span class="material-icons-outlined text-sm">phone</span>
                                    {{ $user['phone'] }}
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm">
                                <div class="text-gray-900 dark:text-white">Avg. Sleep: <span class="font-semibold">{{ $user['avgSleep'] }}</span></div>
                                <div class="text-gray-500 dark:text-gray-400 text-xs">Quality: {{ $user['quality'] }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if($user['status'] == 'Active')
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800 dark:bg-primary/20 dark:text-indigo-300 border border-indigo-200 dark:border-indigo-500/30">
                                Active
                            </span>
                            @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-500/20 dark:text-red-300 border border-red-200 dark:border-red-500/30">
                                Not Active
                            </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                            <div>{{ $user['date'] }}</div>
                            <div class="text-xs mt-0.5">{{ $user['time'] }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <button class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                                <span class="material-icons-outlined text-gray-500 dark:text-gray-400">history</span>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                    <tr class="h-full">
                        <td class="py-12 text-center text-gray-400 dark:text-gray-600 text-sm" colspan="6">
                            No more users to display
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-auto px-6 py-4 border-t border-gray-200 dark:border-gray-700 flex items-center justify-between text-sm text-gray-500 dark:text-gray-400">
            <span>Showing 1-2 of 4500</span>
            <div class="flex gap-2">
                <button class="px-3 py-1 rounded border border-gray-300 dark:border-gray-600 disabled:opacity-50" disabled>Prev</button>
                <button class="px-3 py-1 rounded border border-gray-300 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-white/5">Next</button>
            </div>
        </div>
    </div>
</div>
@endsection
