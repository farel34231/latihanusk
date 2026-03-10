<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $request){
    $user = User::create($request->all());

    return response()->json([
        'data' => $user
    ]);
    }

    public function login(Request $request){
        $auth= Auth::attempt([
            "email" => $request->email,
            "password"=> $request->password,
        ]);
        if(!$auth){
            return response()->json([
                'status' =>'failed',
                'message' => 'username or password incorect'
            ],422);
        }
        $user = Auth::guard("sanctum")->user();

        $token =$user->createToken("api")->plainTextToken;
        
        return response()->json([
            'status' => "success",
            "data" => $user,
            "token" => $token,
        ]);
    }

     public function logout(Request $request){
        $user = Auth::guard("sanctum")->user();
        $user->tokens()->delete();


        return response()->json([
            'status' => "success",
        ]);

    }
}
