<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function register (Request $request)
    {
       // dd($request->all());
       // dd (bcrypt($request->password));

        // Validate the request data
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // dd("After request validation");

        // Create a new user instance
        $user = \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);
        
        // Byemche hala laeno fetna w hatayna HasApiToken Models User
        $token = $user->createToken ('token')->plainTextToken;

        // Return a response 
        return response()->json([
            'message' => 'User registered successfully', 
            'user' => $user,
            'taken' => $token,
        ], 201);
    }

    public function login (Request $request) 
    {
        // Validate the request data
        // dd($request->all());
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        // dd("After Validation");

        // Attempt to authenticate the user yeteakad men email w password
        if (!\Auth::attempt($request->only('email', 'password'))) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        // Get the authenticated user
        $user = \Auth::user();

        // Create a new token for the user
        $token = $user->createToken('token')->plainTextToken;

        // Return a response
        return response()->json([
            'message' => 'User logged in successfully!',
            'user' => $user,
            'token' => $token,
        ]);
    }
}