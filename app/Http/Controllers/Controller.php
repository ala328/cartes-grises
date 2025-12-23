<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $r)
    {
        $r->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users',
            'password'=>'required|min:6',
            'role'=>'required'
        ]);

        $user = User::create([
            'name'=>$r->name,
            'email'=>$r->email,
            'password'=>Hash::make($r->password),
            'role'=>$r->role
        ]);

        $token = $user->createToken('token')->plainTextToken;

        return response()->json(compact('user','token'));
    }

    public function login(Request $r)
    {
        $user = User::where('email',$r->email)->first();

        if(!$user || !Hash::check($r->password,$user->password)){
            return response()->json(['message'=>'Erreur login'],401);
        }

        $token = $user->createToken('token')->plainTextToken;
        return response()->json(compact('user','token'));
    }

    public function logout(Request $r)
    {
        $r->user()->tokens()->delete();
        return response()->json(['message'=>'Logout OK']);
    }
}
