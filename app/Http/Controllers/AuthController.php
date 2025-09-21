<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    public $oldToken;

    public function __construct(Request $request) {
        $this->oldToken = $request->bearerToken() ;
    }

    public function register(Request $request){
        $validate = $request->validate([
            'name'=>'required|string',
            'email'=>'required|email',
            'password'=>'required|max:8'
        ]);
        $validate['password'] = Hash::make($validate['password']);

        $token = JWTAuth::fromUSer(User::create($validate));

        return response()->json([
            'message'=>'success',
            'token'=> $token
        ]);
    }

    public function login(Request $request){
        $validate = $request->validate([
            'email'=>'required|email',
            'password'=>'required|max:8'
        ]);

        $token = Auth::attempt($validate);

        if(!$token){
            abort(401,'Credenciais Invalidas ');
        }

        return response()->json([
            'message'=>'success',
            'token'=>$token
        ]);
    }

    public function logout(Request $request){
        JWTAuth::setToken($this->oldToken)->invalidate();
        //ou auth('api')->logout()

        return response()->json(['message'=>'Token Invalidado']);
    }

    public function refresh(Request $request){
        $token = JWTAuth::setToken($this->oldToken)->refresh();
        //ou auth('api')->refresh()

        return response()->json([
            'message'=>'Token Redefinido',
            'toke'=>$token
        ]);
    }
}
