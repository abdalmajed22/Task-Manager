<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResorce;
use App\Mail\WelcomeMail;
use App\Models\User;
use Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name'=>'required|string|max:100',
            'email'=>'required|string|email|unique:users,email', #unique  تمنع تكرار الايميل 
            'password'=>'required|string|min:8|confirmed'  #confirmed تاكيد كلمة السر 

        ]);
        $user=User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password)  #Hash::make تشفير كلمة السر في قاعدة البيانات
        ]);
        Mail::to($user->email)->send(new WelcomeMail($user));
        return response()->json([
            'message'=>'yes create register',
            'user'=>$user
        ],201);


    }
    public function login(Request $request)
    {
        $request->validate([
            'email'=>'required|string|email',
            'password'=>'required|string'

        ]);


        if(! Auth::attempt($request->only('email','password')))
            return response()->json([
        'message'=>'no ']
        ,200);

        $user=User::where('email',$request->email)->firstorFail();
        $token=$user->CreateToken('token')->plainTextToken; #plainTexttoken هاي تحول token الى نص 
        return response()->json([
            'message'=>' yes login ',
            'user'=>$user,
            'token'=>$token
        ], 200 );


    }
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();      #CurrentAccessToken() ال token الحالي
        return response()->json(['message'=>'yes delete token'],200);
         
    }
    


    public function getProfile(int $id)
    {
        $profile=User::findOrFail($id)->profile;
        return response()->json($profile,200);
    }
    public function getTasks(int $id)
    {
        $tasks=User::findOrFail($id)->tasks;
        return response()->json($tasks,200);

    }
    public function GetUser()
    {
        $user_id=Auth::user()->id;
        $userData=User::with('profile')->findOrFail($user_id);
        return new UserResorce($userData);
    }
}
