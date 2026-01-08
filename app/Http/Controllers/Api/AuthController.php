<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users',
            'password'=>'required|min:6'
        ]);

        $user = User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password)
        ]);

        // Fire Registered Event
        event(new Registered($user));

        return response()->json([
            'message'=>'User registered successfully',
            'user'=>$user
        ]);
    }

    public function login(Request $request)
    {
        $validate = Validator::make($request->all(),[
            'email' => 'required|email|exists:users',
            'password' => 'required'

        ]);
        if($validate->fails()){
            return response()->json([
                'errors' => $validate->errors()
            ],422);
        }

        $reqData = request()->only('email','password');
        if(Auth::attempt($reqData)){
            $user = Auth::user();
            $data['token'] = $user->createToken('userToken')->plainTextToken;
            $data['user'] = $user;
            return response()->json($data,200);
        }else{
            $data['loginField'] = 'Email Or Password Incorrect';
            return response()->json([
                'errors' => $data
            ],401);
        }
    }

}
