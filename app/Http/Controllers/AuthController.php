<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    //
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required']
        ]);

        if (!Auth::attempt($credentials)) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Invalid credentials'
            ], 401);
        }
        /**
         * @var  \App\Models\User $user
         */
        $user = Auth::user();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'message' => 'Succesfully logged in',
            'data' => $user,
            'access_token' => $token,
            'token_type' => 'Bearer'
        ]);
    }

    public function logout(Request $request)
    {
        /**
         * @var  \App\Models\User $user
         */
        $user = Auth::user();
        /**
         * @var \Laravel\Sanctum\PersonalAccessToken $token
         */
        $token = $user->currentAccessToken();
        $token->delete();

        return response()->json(['message' => 'Logged out successfully']);
    }
}