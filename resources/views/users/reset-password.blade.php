@extends('layouts.admin')

@section('title', 'Reset Password User')

@section('content')
<div class="space-y-6 max-w-[1200px] mx-auto">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">Reset Password User</h1>
    </div>

    <!-- Search User -->
    <div class="bg-surface-light dark:bg-surface-dark rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700/50 p-6">
        <h3 class="text-lg font-medium mb-4">Cari User</h3>
        <div class="flex gap-4">
            <div class="relative flex-1">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <span class="material-icons-outlined text-gray-400">search</span>
                </span>
                <input class="block w-full pl-10 pr-3 py-3 border border-gray-200 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-background-dark/50 text-sm placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary/50 transition-all" placeholder="Masukkan nama, email, atau ID user..." type="text" id="searchUser"/>
            </div>
            <button class="px-6 py-3 bg-primary text-white rounded-xl hover:bg-primary/90 transition-colors font-medium">
                Cari
            </button>
        </div>
    </div>

    <!-- User Info Card -->
    <div class="bg-surface-light dark:bg-surface-dark rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700/50 p-6">
        <h3 class="text-lg font-medium mb-6">Informasi User</h3>
        
        <div class="flex items-center gap-6 p-4 bg-gray-50 dark:bg-background-dark/50 rounded-xl mb-6">
            <div class="p-3 rounded-full bg-gray-200 dark:bg-gray-700 text-gray-500 dark:text-gray-300">
                <span class="material-icons-outlined text-4xl">account_circle</span>
            </div>
            <div>
                <div class="font-semibold text-lg text-gray-900 dark:text-white">Alfonso de</div>
                <div class="text-sm text-gray-500 dark:text-gray-400">ID #418230</div>
                <div class="text-sm text-gray-500 dark:text-gray-400">Alfonso.de@gmail.com</div>
            </div>
            <div class="ml-auto">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800 dark:bg-primary/20 dark:text-indigo-300 border border-indigo-200 dark:border-indigo-500/30">
                    Active
                </span>
            </div>
        </div>
    </div>

    <!-- Reset Password Form -->
    <div class="bg-surface-light dark:bg-surface-dark rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700/50 p-6">
        <h3 class="text-lg font-medium mb-6">Reset Password</h3>
        
        <form class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- New Password -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Password Baru</label>
                    <div class="relative">
                        <input type="password" id="newPassword" class="block w-full px-4 py-3 border border-gray-200 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-background-dark/50 text-sm focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary/50 transition-all" placeholder="Masukkan password baru"/>
                        <button type="button" onclick="togglePassword('newPassword')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <span class="material-icons-outlined text-xl">visibility</span>
                        </button>
                    </div>
                </div>

                <!-- Confirm Password -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Konfirmasi Password</label>
                    <div class="relative">
                        <input type="password" id="confirmPassword" class="block w-full px-4 py-3 border border-gray-200 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-background-dark/50 text-sm focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary/50 transition-all" placeholder="Konfirmasi password baru"/>
                        <button type="button" onclick="togglePassword('confirmPassword')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <span class="material-icons-outlined text-xl">visibility</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Password Requirements -->
            <div class="p-4 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-700/50 rounded-xl">
                <h4 class="text-sm font-medium text-yellow-800 dark:text-yellow-300 mb-2">Persyaratan Password:</h4>
                <ul class="text-sm text-yellow-700 dark:text-yellow-400 space-y-1 list-disc list-inside">
                    <li>Minimal 8 karakter</li>
                    <li>Mengandung huruf besar dan huruf kecil</li>
                    <li>Mengandung minimal 1 angka</li>
                    <li>Mengandung minimal 1 karakter spesial (!@#$%^&*)</li>
                </ul>
            </div>

            <!-- Buttons -->
            <div class="flex justify-end gap-4 pt-4">
                <button type="button" class="px-6 py-3 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-gray-50 dark:hover:bg-background-dark/50 transition-colors font-medium">
                    Batal
                </button>
                <button type="submit" class="px-6 py-3 bg-red-500 text-white rounded-xl hover:bg-red-600 transition-colors font-medium">
                    Reset Password
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function togglePassword(inputId) {
        const input = document.getElementById(inputId);
        const icon = input.parentElement.querySelector('.material-icons-outlined');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.textContent = 'visibility_off';
        } else {
            input.type = 'password';
            icon.textContent = 'visibility';
        }
    }
</script>
@endpush
@endsection
