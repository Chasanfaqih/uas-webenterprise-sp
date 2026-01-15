<!DOCTYPE html>
<html class="dark" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sleepy Panda - @yield('title', 'Analisa Tidur Anda')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@800;900&family=Quicksand:wght@400;500;600;700&family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography,container-queries"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#008080",
                        "background-light": "#f0f4f8",
                        "background-dark": "#1a1c2e",
                        "input-dark": "rgba(42, 45, 69, 0.6)",
                    },
                    fontFamily: {
                        display: ["Inter", "sans-serif"],
                        body: ["Quicksand", "sans-serif"],
                        outfit: ["Outfit", "sans-serif"],
                    },
                    borderRadius: {
                        DEFAULT: "12px",
                    },
                },
            },
        };
    </script>
    <style type="text/tailwindcss">
        body {
            font-family: 'Quicksand', sans-serif;
        }
        .panda-z {
            animation: float 3s ease-in-out infinite;
        }
        .panda-illustration {
            filter: drop-shadow(0 0 15px rgba(255, 255, 255, 0.1));
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); opacity: 0.3; }
            50% { transform: translateY(-10px); opacity: 1; }
        }
        .auth-section {
            transition: opacity 0.3s ease-in-out, transform 0.3s ease-in-out;
        }
        .auth-section.hidden {
            display: none;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .btn-disabled {
            opacity: 0.5;
            cursor: not-allowed;
            pointer-events: none;
        }
    </style>
</head>
<body class="bg-background-dark min-h-screen flex flex-col items-center justify-center p-4">
    
    {{-- Landing Section --}}
    <section id="landing-section" class="auth-section w-full max-w-lg text-center flex flex-col items-center gap-12 py-12">
        <div class="flex flex-col items-center space-y-4">
            <div class="relative panda-illustration mb-2">
                <img src="{{ asset('images/panda-icon.png') }}" alt="Sleepy Panda" class="w-48 h-auto">
            </div>
            <h1 class="text-5xl font-bold tracking-tight text-white font-outfit">
                Sleepy Panda
            </h1>
        </div>

        <p class="text-lg text-white max-w-sm leading-relaxed px-4 font-normal font-outfit">
            Mulai dengan masuk atau mendaftar untuk melihat analisa tidur mu.
        </p>

        <div class="flex flex-col w-full max-w-xs space-y-4 px-4">
            <button onclick="showSection('login')" class="bg-primary hover:bg-teal-700 text-white font-semibold py-4 px-8 rounded-2xl shadow-lg shadow-primary/20 transition-all active:scale-[0.98]">
                Masuk
            </button>
            <button onclick="showSection('register')" class="bg-white text-primary font-semibold py-4 px-8 rounded-2xl border border-transparent shadow-sm hover:bg-slate-50 transition-all active:scale-[0.98]">
                Daftar
            </button>
        </div>
    </section>

    {{-- Login Section --}}
    <section id="login-section" class="auth-section hidden w-full max-w-md bg-transparent">
        <div class="flex flex-col items-center mb-10">
            <div class="relative mb-4 flex flex-col items-center">
                <div class="flex items-center justify-center">
                    <img src="{{ asset('images/panda-icon.png') }}" alt="Sleepy Panda" class="w-36 h-auto">
                </div>
                <h1 class="text-4xl font-black text-white mt-2 tracking-tight text-center font-display uppercase">Sleepy Panda</h1>
            </div>
            <p class="text-white text-center text-sm md:text-base px-4 font-medium">
                Masuk menggunakan akun yang sudah kamu daftarkan
            </p>
        </div>

        <form id="login-form" action="{{ route('login') }}" class="space-y-5" method="POST" onsubmit="return validateLoginForm()">
            @csrf
            
            {{-- Email Field --}}
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <span class="material-symbols-outlined text-slate-500 text-xl">mail</span>
                </div>
                <input 
                    class="block w-full pl-12 pr-4 py-4 bg-input-dark border-transparent focus:border-primary focus:ring-2 focus:ring-primary/20 rounded-2xl text-white placeholder-slate-500 transition-all" 
                    id="login-email" 
                    name="email" 
                    placeholder="Email" 
                    type="email"
                    value="{{ old('email') }}"
                    oninput="validateLoginEmail()"
                />
                <p id="login-email-error" class="text-red-500 text-sm mt-1 pl-4 hidden"></p>
                @error('email')
                    <p class="text-red-500 text-sm mt-1 pl-4">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password Field --}}
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <span class="material-symbols-outlined text-slate-500 text-xl">lock</span>
                </div>
                <input 
                    class="block w-full pl-12 pr-12 py-4 bg-input-dark border-transparent focus:border-primary focus:ring-2 focus:ring-primary/20 rounded-2xl text-white placeholder-slate-500 transition-all" 
                    id="login-password" 
                    name="password" 
                    placeholder="Password" 
                    type="password"
                    oninput="validateLoginPassword()"
                />
                <div class="absolute inset-y-0 right-0 pr-4 flex items-center">
                    <button type="button" onclick="togglePassword('login-password', this)" class="text-slate-500 hover:text-slate-300">
                        <span class="material-symbols-outlined text-xl">visibility_off</span>
                    </button>
                </div>
                <p id="login-password-error" class="text-red-500 text-sm mt-1 pl-4 hidden"></p>
                @error('password')
                    <p class="text-red-500 text-sm mt-1 pl-4">{{ $message }}</p>
                @enderror
            </div>

            <button id="login-btn" class="w-full py-4 px-6 bg-primary hover:bg-teal-700 text-white font-bold rounded-2xl shadow-lg shadow-primary/20 transition-all transform hover:scale-[1.01] active:scale-95" type="submit">
                Masuk
            </button>
        </form>

        <div class="mt-6 text-center">
            <p class="text-slate-400 text-sm font-semibold">
                <a onclick="showSection('forgot-password')" class="text-primary hover:underline cursor-pointer">
                    Lupa password?
                </a>
            </p>
        </div>

        <div class="mt-6 text-center">
            <p class="text-slate-400 text-sm">
                Belum memiliki akun?
                <a onclick="showSection('register')" class="text-primary font-bold hover:underline ml-1 cursor-pointer">
                    Daftar sekarang
                </a>
            </p>
            <p class="text-slate-400 text-sm mt-4">
                <a onclick="showSection('landing')" class="text-slate-500 hover:text-slate-300 cursor-pointer">
                    <span class="material-symbols-outlined text-sm align-middle">arrow_back</span>
                    Kembali
                </a>
            </p>
        </div>
    </section>

    {{-- Register Section --}}
    <section id="register-section" class="auth-section hidden w-full max-w-md bg-transparent">
        <div class="flex flex-col items-center mb-10 text-center">
            <div class="relative mb-2 flex flex-col items-center">
                <div class="flex items-center justify-center">
                    <img src="{{ asset('images/panda-icon.png') }}" alt="Sleepy Panda" class="w-36 h-auto">
                </div>
                <h1 class="text-4xl font-black text-white mt-2 tracking-tight font-display uppercase">Sleepy Panda</h1>
            </div>
            <p class="text-white text-sm md:text-base px-4 font-semibold max-w-xs mx-auto">
                Daftar menggunakan email yang valid
            </p>
        </div>

        <form id="register-form" action="{{ route('register') }}" class="space-y-4" method="POST" onsubmit="return validateRegisterForm()">
            @csrf
            
            {{-- Email Field --}}
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <span class="material-symbols-outlined text-white text-xl">mail</span>
                </div>
                <input 
                    class="block w-full pl-12 pr-4 py-4 bg-input-dark border-transparent focus:border-primary focus:ring-2 focus:ring-primary/20 rounded-2xl text-white placeholder-slate-400 transition-all" 
                    id="register-email" 
                    name="email" 
                    placeholder="Email" 
                    type="email"
                    value="{{ old('email') }}"
                    oninput="validateRegisterEmail()"
                />
                <p id="register-email-error" class="text-red-500 text-sm mt-1 pl-4 hidden"></p>
                @error('email')
                    <p class="text-red-500 text-sm mt-1 pl-4">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password Field --}}
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <span class="material-symbols-outlined text-white text-xl">lock</span>
                </div>
                <input 
                    class="block w-full pl-12 pr-12 py-4 bg-input-dark border-transparent focus:border-primary focus:ring-2 focus:ring-primary/20 rounded-2xl text-white placeholder-slate-400 transition-all" 
                    id="register-password" 
                    name="password" 
                    placeholder="Password" 
                    type="password"
                    oninput="validateRegisterPassword()"
                />
                <div class="absolute inset-y-0 right-0 pr-4 flex items-center">
                    <button type="button" onclick="togglePassword('register-password', this)" class="text-slate-500 hover:text-slate-300">
                        <span class="material-symbols-outlined text-xl">visibility_off</span>
                    </button>
                </div>
                <p id="register-password-error" class="text-red-500 text-sm mt-1 pl-4 hidden"></p>
                @error('password')
                    <p class="text-red-500 text-sm mt-1 pl-4">{{ $message }}</p>
                @enderror
            </div>

            <button id="register-btn" class="w-full py-4 px-6 bg-primary hover:bg-teal-700 text-white font-bold rounded-2xl shadow-lg shadow-primary/20 transition-all transform hover:scale-[1.01] active:scale-95 mt-2 btn-disabled" type="submit" disabled>
                Daftar
            </button>
        </form>

        <div class="mt-8 text-center">
            <p class="text-slate-400 text-sm">
                Sudah memiliki akun?
                <a onclick="showSection('login')" class="text-primary font-bold hover:underline ml-1 cursor-pointer">
                    Masuk sekarang
                </a>
            </p>
            <p class="text-slate-400 text-sm mt-4">
                <a onclick="showSection('landing')" class="text-slate-500 hover:text-slate-300 cursor-pointer">
                    <span class="material-symbols-outlined text-sm align-middle">arrow_back</span>
                    Kembali
                </a>
            </p>
        </div>
    </section>

    {{-- Forgot Password Section --}}
    <section id="forgot-password-section" class="auth-section hidden w-full max-w-md bg-transparent">
        <div class="flex flex-col items-center mb-10 text-center">
            <div class="relative mb-2 flex flex-col items-center">
                <div class="flex items-center justify-center">
                    <img src="{{ asset('images/panda-icon.png') }}" alt="Sleepy Panda" class="w-36 h-auto">
                </div>
                <h1 class="text-4xl font-black text-white mt-2 tracking-tight font-display uppercase">Sleepy Panda</h1>
            </div>
            <h2 class="text-2xl font-bold text-white mt-4">Lupa password?</h2>
            <p class="text-white text-sm md:text-base px-4 font-medium max-w-xs mx-auto mt-2">
                Instruksi untuk melakukan reset password akan dikirim melalui email yang kamu gunakan untuk mendaftar
            </p>
        </div>

        <form id="forgot-form" action="{{ route('password.email') }}" class="space-y-4" method="POST" onsubmit="return validateForgotForm()">
            @csrf
            
            {{-- Email Field --}}
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <span class="material-symbols-outlined text-white text-xl">mail</span>
                </div>
                <input 
                    class="block w-full pl-12 pr-4 py-4 bg-input-dark border-transparent focus:border-primary focus:ring-2 focus:ring-primary/20 rounded-2xl text-white placeholder-slate-400 transition-all" 
                    id="forgot-email" 
                    name="email" 
                    placeholder="Email" 
                    type="email"
                    value="{{ old('email') }}"
                    oninput="validateForgotEmail()"
                />
                <p id="forgot-email-error" class="text-red-500 text-sm mt-1 pl-4 hidden"></p>
                @error('email')
                    <p class="text-red-500 text-sm mt-1 pl-4">{{ $message }}</p>
                @enderror
            </div>

            @if(session('status'))
                <p class="text-green-500 text-sm mt-1 pl-4">{{ session('status') }}</p>
            @endif

            <button id="forgot-btn" class="w-full py-4 px-6 bg-primary hover:bg-teal-700 text-white font-bold rounded-2xl shadow-lg shadow-primary/20 transition-all transform hover:scale-[1.01] active:scale-95 mt-2" type="submit">
                Reset Password
            </button>
        </form>

        <div class="mt-8 text-center">
            <p class="text-slate-400 text-sm">
                <a onclick="showSection('login')" class="text-slate-500 hover:text-slate-300 cursor-pointer">
                    <span class="material-symbols-outlined text-sm align-middle">arrow_back</span>
                    Kembali ke Login
                </a>
            </p>
        </div>
    </section>

    {{-- Bottom Gradient Line --}}
    <div class="fixed bottom-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-primary/20 to-transparent"></div>

    <script>
        // Daftar domain yang tidak diperbolehkan
        const invalidDomains = ['ganteng.com'];
        
        // Validasi email format dan domain
        function isValidEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }
        
        function hasInvalidDomain(email) {
            const domain = email.split('@')[1];
            if (!domain) return false;
            return invalidDomains.includes(domain.toLowerCase());
        }

        // ==================== LOGIN VALIDATION ====================
        function validateLoginEmail() {
            const email = document.getElementById('login-email').value;
            const errorEl = document.getElementById('login-email-error');
            
            if (email === '') {
                errorEl.textContent = '';
                errorEl.classList.add('hidden');
                return false;
            }
            
            if (!isValidEmail(email) || hasInvalidDomain(email)) {
                errorEl.textContent = 'username/password incorrect';
                errorEl.classList.remove('hidden');
                return false;
            }
            
            errorEl.classList.add('hidden');
            return true;
        }
        
        function validateLoginPassword() {
            const password = document.getElementById('login-password').value;
            const errorEl = document.getElementById('login-password-error');
            
            if (password === '') {
                errorEl.textContent = '';
                errorEl.classList.add('hidden');
                return false;
            }
            
            if (password.length < 8) {
                errorEl.textContent = 'username/password incorrect';
                errorEl.classList.remove('hidden');
                return false;
            }
            
            errorEl.classList.add('hidden');
            return true;
        }
        
        function validateLoginForm() {
            const email = document.getElementById('login-email').value;
            const password = document.getElementById('login-password').value;
            const emailError = document.getElementById('login-email-error');
            const passwordError = document.getElementById('login-password-error');
            
            let isValid = true;
            
            // Check if email is empty
            if (email === '') {
                emailError.textContent = 'Email tidak boleh kosong';
                emailError.classList.remove('hidden');
                isValid = false;
            } else if (!isValidEmail(email) || hasInvalidDomain(email)) {
                emailError.textContent = 'username/password incorrect';
                emailError.classList.remove('hidden');
                isValid = false;
            } else {
                emailError.classList.add('hidden');
            }
            
            // Check if password is empty
            if (password === '') {
                passwordError.textContent = 'Password tidak boleh kosong';
                passwordError.classList.remove('hidden');
                isValid = false;
            } else if (password.length < 8) {
                passwordError.textContent = 'username/password incorrect';
                passwordError.classList.remove('hidden');
                isValid = false;
            } else {
                passwordError.classList.add('hidden');
            }
            
            return isValid;
        }

        // ==================== REGISTER VALIDATION ====================
        let registerEmailValid = false;
        let registerPasswordValid = false;
        
        function validateRegisterEmail() {
            const email = document.getElementById('register-email').value;
            const errorEl = document.getElementById('register-email-error');
            
            if (email === '') {
                errorEl.textContent = '';
                errorEl.classList.add('hidden');
                registerEmailValid = false;
                updateRegisterButton();
                return false;
            }
            
            if (!isValidEmail(email) || hasInvalidDomain(email)) {
                errorEl.textContent = 'username/password incorrect';
                errorEl.classList.remove('hidden');
                registerEmailValid = false;
                updateRegisterButton();
                return false;
            }
            
            errorEl.classList.add('hidden');
            registerEmailValid = true;
            updateRegisterButton();
            return true;
        }
        
        function validateRegisterPassword() {
            const password = document.getElementById('register-password').value;
            const errorEl = document.getElementById('register-password-error');
            
            if (password === '') {
                errorEl.textContent = '';
                errorEl.classList.add('hidden');
                registerPasswordValid = false;
                updateRegisterButton();
                return false;
            }
            
            if (password.length < 8) {
                errorEl.textContent = 'Password harus lebih dari 8 karakter';
                errorEl.classList.remove('hidden');
                registerPasswordValid = false;
                updateRegisterButton();
                return false;
            }
            
            errorEl.classList.add('hidden');
            registerPasswordValid = true;
            updateRegisterButton();
            return true;
        }
        
        function updateRegisterButton() {
            const btn = document.getElementById('register-btn');
            if (registerEmailValid && registerPasswordValid) {
                btn.disabled = false;
                btn.classList.remove('btn-disabled');
            } else {
                btn.disabled = true;
                btn.classList.add('btn-disabled');
            }
        }
        
        function validateRegisterForm() {
            const email = document.getElementById('register-email').value;
            const password = document.getElementById('register-password').value;
            
            if (email === '' || password === '') {
                return false;
            }
            
            return registerEmailValid && registerPasswordValid;
        }

        // ==================== FORGOT PASSWORD VALIDATION ====================
        function validateForgotEmail() {
            const email = document.getElementById('forgot-email').value;
            const errorEl = document.getElementById('forgot-email-error');
            
            if (email === '') {
                errorEl.textContent = 'Email tidak boleh kosong';
                errorEl.classList.remove('hidden');
                return false;
            }
            
            if (!isValidEmail(email)) {
                errorEl.textContent = 'Email Anda Salah';
                errorEl.classList.remove('hidden');
                return false;
            }
            
            errorEl.classList.add('hidden');
            return true;
        }
        
        function validateForgotForm() {
            const email = document.getElementById('forgot-email').value;
            const errorEl = document.getElementById('forgot-email-error');
            
            if (email === '') {
                errorEl.textContent = 'Email tidak boleh kosong';
                errorEl.classList.remove('hidden');
                return false;
            }
            
            if (!isValidEmail(email)) {
                errorEl.textContent = 'Email Anda Salah';
                errorEl.classList.remove('hidden');
                return false;
            }
            
            errorEl.classList.add('hidden');
            return true;
        }

        // ==================== SECTION NAVIGATION ====================
        function showSection(section) {
            const sections = ['landing', 'login', 'register', 'forgot-password'];
            sections.forEach(s => {
                const el = document.getElementById(s + '-section');
                if (el) {
                    if (s === section) {
                        el.classList.remove('hidden');
                    } else {
                        el.classList.add('hidden');
                    }
                }
            });
            
            // Update URL hash for deep linking
            window.location.hash = section === 'landing' ? '' : section;
        }

        // Toggle password visibility
        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);
            const icon = button.querySelector('.material-symbols-outlined');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.textContent = 'visibility';
            } else {
                input.type = 'password';
                icon.textContent = 'visibility_off';
            }
        }

        // Handle URL hash on page load
        document.addEventListener('DOMContentLoaded', function() {
            const hash = window.location.hash.replace('#', '');
            if (hash === 'login' || hash === 'register' || hash === 'forgot-password') {
                showSection(hash);
            }
            
            // Show section if there are errors or session data
            @if(session('forgot_password') || session('status'))
                showSection('forgot-password');
            @elseif($errors->any() && old('_token'))
                @if(old('register'))
                    showSection('register');
                @else
                    showSection('login');
                @endif
            @endif
        });

        // Handle browser back/forward
        window.addEventListener('hashchange', function() {
            const hash = window.location.hash.replace('#', '');
            if (hash === 'login' || hash === 'register' || hash === 'forgot-password') {
                showSection(hash);
            } else {
                showSection('landing');
            }
        });
    </script>
</body>
</html>
