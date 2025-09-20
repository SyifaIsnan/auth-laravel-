<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function register (Request $request){
        $validate = Validator::make($request->all(), [
            'nama'=>'required|string|max:255',
            'email'=>'required|email|max:255|unique:users',
            'password'=>'required|string|min:8|confirmed',
            
        ]);

        if($validate->fails()){
            return response()->json([
                'success'=>'false',
                'error'=> $validate->errors(),
            ], 403); 
        }

        $user = User::create([
            'nama'=> $request->nama,
            'email'=> $request->email,
            'password'=> Hash::make($request->password)

        ]);

        return response()->json([  
           'success'=> 'true',
           'data'=> $user,
            'message'=>'Anda berhasil membuat akun'
        ],201);

    }

    public function login (Request $request){
        $validate = Validator::make($request->all(), [
            'email'=>'required|string|max:255|unique:user',
            'password'=>'required|string|min:8|confirmed',
            
        ]);

        if($validate->fails()){
            return response()->json([
                'success'=>'false',
                'error'=> $validate->errors(),
            ]);
        }

        $user = User::where('email', $request->email)->first();
        $token = $user->createToken('auth_token')->plainTextToken;

        if(!Auth::attempt($request->only)){
            return response()->json([
                'success'=> 'false',
                'error'=> $validate->errors(),
                'message'=>'Unauthorized login.'
            ], 400);
        }

        return response()->json([
            'status'=> 'true',
            'data'=>[
                'user'=> $user,
                'access_token'=> $token,
                'token_type'=>'Bearer'
            ],
            'message'=> 'Anda berhasil login'
        ]);
    }

    public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'status'=> 'true',
            'message'=> 'berhasil logout'
        ],201);
    }
}
