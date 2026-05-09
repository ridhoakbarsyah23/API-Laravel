<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function generateToken(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'date_request' => 'required'
        ]);

        // create dummy user
        $user = User::firstOrCreate(
            [
                'email' => $request->name . '@example.com'
            ],
            [
                'name' => $request->name,
                'password' => bcrypt('password')
            ]
        );

        // token expired 1 hour
        $customClaims = [
            'exp' => now()->addHour()->timestamp
        ];

        // generate token
        $token = JWTAuth::customClaims($customClaims)->fromUser($user);

        return response()->json([
            'name' => $request->name,
            'date_request' => $request->date_request,
            'token' => $token,
            'exp' => '1 hour'
        ]);
    }

    public function profile()
    {
        return response()->json([
            'success' => true,
            'user' => Auth::user()
        ]);
    }
}