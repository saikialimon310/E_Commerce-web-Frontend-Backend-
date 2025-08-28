<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class apiLoginController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        // Attempt to log the user in with the given credentials
        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $token = $user->createToken('YourAppName')->accessToken;

            // return response()->json([
            //     'status' => true,
            //     'message' => 'Login successful',
            //     'token' => $token,  // Return Passport token
            //     'user' => $user,
            // ]);

            return response()->json([
                'status' => true,
                'message' => 'Login successful',
                'token' => $user->createToken('YourAppName')->plainTextToken,  // this returns just the token string
                'user' => $user,
            ]);

        }

        return response()->json([
            'status' => false,
            'message' => 'Invalid credentials',
        ], 401);
    }

    public function register(Request $request)
{
    // Step 1: Validate incoming request
    $validator = Validator::make($request->all(), [
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
        'password' => ['required', 'string', 'min:8', 'confirmed'], // requires password_confirmation
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'message' => 'Validation errors',
            'errors' => $validator->errors(),
        ], 422);
    }

    // Step 2: Create the user
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);

    // Step 3: Attempt login
    if (Auth::attempt($request->only('email', 'password'))) {
        $user = Auth::user();

        return response()->json([
            'status' => true,
            'message' => 'Registration and login successful',
            'token' => $user->createToken('YourAppName')->plainTextToken, // Sanctum
            'user' => $user,
        ]);
    }

    return response()->json([
        'status' => false,
        'message' => 'Login failed after registration',
    ], 401);
}

    public function logout(Request $request)
{
    // Revoke the token that was used to authenticate the current request
    $request->user()->currentAccessToken()->delete();

    return response()->json([
        'status' => true,
        'message' => 'Logged out successfully',
    ]);
}

}
