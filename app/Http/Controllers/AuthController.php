<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Email atau Password salah'], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => $user
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(["message" => "Success"]);
    }

    public function register(Request $request)
    {

        $validate = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            "password" => 'required|string|min:8',
            "phone" => 'required|numeric|digits_between:10,14',
            "role" => 'required|string|max:255',
        ]);

         $validate['password'] = Hash::make($validate['password']);

        $register = User::create($validate);

        return response()->json(['message' => "Success"]);
    }
}
