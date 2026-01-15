<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    // Daftar domain yang tidak diperbolehkan
    protected $invalidDomains = ['ganteng.com'];

    /**
     * Check if email has invalid domain
     */
    protected function hasInvalidDomain($email)
    {
        $parts = explode('@', $email);
        $domain = $parts[1] ?? '';
        return in_array(strtolower($domain), $this->invalidDomains);
    }

    /**
     * Handle user login with hashed_password decryption
     */
    public function login(Request $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');

        // Validasi tidak boleh kosong
        if (empty($email)) {
            return back()->withErrors([
                'email' => 'Email tidak boleh kosong',
            ]);
        }

        if (empty($password)) {
            return back()->withErrors([
                'password' => 'Password tidak boleh kosong',
            ])->onlyInput('email');
        }

        // Validasi format email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return back()->withErrors([
                'email' => 'username/password incorrect',
            ])->onlyInput('email');
        }

        // Validasi domain tidak boleh @ganteng.com
        if ($this->hasInvalidDomain($email)) {
            return back()->withErrors([
                'email' => 'username/password incorrect',
            ])->onlyInput('email');
        }

        // Validasi password minimal 8 karakter
        if (strlen($password) < 8) {
            return back()->withErrors([
                'password' => 'username/password incorrect',
            ])->onlyInput('email');
        }

        // Find user by email
        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'username/password incorrect',
            ])->onlyInput('email');
        }

        // Decrypt/verify hashed_password using Hash::check
        if (!Hash::check($password, $user->hashed_password)) {
            return back()->withErrors([
                'email' => 'username/password incorrect',
            ])->onlyInput('email');
        }

        // Login user
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        // Create Passport access token for API (JWT with 30 min expiry)
        $token = $user->createToken('SleepyPandaToken')->accessToken;
        
        // Store token in session for API calls
        session(['api_token' => $token]);

        return redirect()->intended('/dashboard');
    }

    /**
     * Handle user registration - saves password as hashed_password
     */
    public function register(Request $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');

        // Validasi tidak boleh kosong
        if (empty($email)) {
            return back()->withErrors([
                'email' => 'Email tidak boleh kosong',
            ])->withInput(['register' => true]);
        }

        if (empty($password)) {
            return back()->withErrors([
                'password' => 'Password tidak boleh kosong',
            ])->withInput(['register' => true, 'email' => $email]);
        }

        // Validasi format email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return back()->withErrors([
                'email' => 'username/password incorrect',
            ])->withInput(['register' => true]);
        }

        // Validasi domain tidak boleh @ganteng.com
        if ($this->hasInvalidDomain($email)) {
            return back()->withErrors([
                'email' => 'username/password incorrect',
            ])->withInput(['register' => true]);
        }

        // Validasi password minimal 8 karakter
        if (strlen($password) < 8) {
            return back()->withErrors([
                'password' => 'Password harus lebih dari 8 karakter',
            ])->withInput(['register' => true, 'email' => $email]);
        }

        // Check if email already exists
        if (User::where('email', $email)->exists()) {
            return back()->withErrors([
                'email' => 'Email sudah terdaftar',
            ])->withInput(['register' => true]);
        }

        // Create user with hashed_password (using bcrypt/Hash)
        $user = User::create([
            'email' => $email,
            'hashed_password' => Hash::make($password), // Password disimpan di kolom hashed_password
        ]);

        // Login user
        Auth::login($user);

        // Create Passport access token for API (JWT with 30 min expiry)
        $token = $user->createToken('SleepyPandaToken')->accessToken;
        
        // Store token in session for API calls
        session(['api_token' => $token]);

        return redirect('/dashboard');
    }

    /**
     * Handle forgot password request - Send OTP via SMTP
     */
    public function forgotPassword(Request $request)
    {
        $email = $request->input('email');

        // Validasi tidak boleh kosong
        if (empty($email)) {
            return back()->withErrors([
                'email' => 'Email tidak boleh kosong',
            ])->with('forgot_password', true);
        }

        // Validasi format email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return back()->withErrors([
                'email' => 'Email Anda Salah',
            ])->with('forgot_password', true);
        }

        // Check if user exists
        $user = User::where('email', $email)->first();
        
        if (!$user) {
            return back()->withErrors([
                'email' => 'Email tidak terdaftar',
            ])->with('forgot_password', true);
        }

        // Generate OTP (6 digit)
        $otp = rand(100000, 999999);
        
        // Store OTP in password_reset_tokens table
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            [
                'token' => Hash::make($otp),
                'created_at' => now(),
            ]
        );

        // Send email with OTP via SMTP
        try {
            Mail::raw("Halo,\n\nKode OTP untuk reset password Sleepy Panda Anda adalah: $otp\n\nKode ini berlaku selama 60 menit.\n\nJika Anda tidak meminta reset password, abaikan email ini.\n\nSalam,\nTim Sleepy Panda", function ($message) use ($email) {
                $message->to($email)
                    ->subject('Reset Password - Sleepy Panda');
            });

            return back()->with('status', 'Kode OTP telah dikirim ke email Anda!')->with('forgot_password', true);
        } catch (\Exception $e) {
            return back()->withErrors([
                'email' => 'Gagal mengirim email. Silakan coba lagi. Error: ' . $e->getMessage(),
            ])->with('forgot_password', true);
        }
    }

    /**
     * Handle user logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/auth');
    }
}
