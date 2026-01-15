<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    /**
     * API Login - Returns JWT access token (expires in 30 minutes)
     * Decrypts hashed_password for verification
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        // Find user by email
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'username/password incorrect'
            ], 401);
        }

        // Decrypt/verify hashed_password using Hash::check (bcrypt)
        if (!Hash::check($request->password, $user->hashed_password)) {
            return response()->json([
                'success' => false,
                'message' => 'username/password incorrect'
            ], 401);
        }

        // Create Passport access token (JWT with HS256, expires in 30 minutes)
        $tokenResult = $user->createToken('SleepyPandaToken');
        $accessToken = $tokenResult->accessToken;

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'email' => $user->email,
                    'created_at' => $user->created_at,
                ],
                'access_token' => $accessToken,
                'token_type' => 'Bearer',
                'expires_in' => 30 * 60, // 30 minutes in seconds
            ]
        ], 200);
    }

    /**
     * API Register - Saves password as hashed_password (bcrypt)
     * Returns JWT access token (expires in 30 minutes)
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        // Create user with hashed_password (using bcrypt/Hash)
        $user = User::create([
            'email' => $request->email,
            'hashed_password' => Hash::make($request->password), // Password disimpan terenkripsi di kolom hashed_password
        ]);

        // Create Passport access token (JWT with HS256, expires in 30 minutes)
        $tokenResult = $user->createToken('SleepyPandaToken');
        $accessToken = $tokenResult->accessToken;

        return response()->json([
            'success' => true,
            'message' => 'Registration successful',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'email' => $user->email,
                    'created_at' => $user->created_at,
                ],
                'access_token' => $accessToken,
                'token_type' => 'Bearer',
                'expires_in' => 30 * 60, // 30 minutes in seconds
            ]
        ], 201);
    }

    /**
     * API Logout - Revokes access token
     */
    public function logout(Request $request)
    {
        // Revoke current access token
        $request->user()->token()->revoke();

        return response()->json([
            'success' => true,
            'message' => 'Logout successful'
        ], 200);
    }

    /**
     * API Dashboard - Protected route example
     */
    public function dashboard(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'success' => true,
            'message' => 'Welcome to dashboard',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'email' => $user->email,
                    'created_at' => $user->created_at,
                ]
            ]
        ], 200);
    }
}
