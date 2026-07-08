<?php

namespace App\Http\Controllers;

use App\Http\Requests\FormRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    /**
     * Display a listing of the resource.
     */
  public function register(Request $request)
  {
    $validate=Validator::make($request->all(),[
        'name'=>'required|string|max:255',
        'email'=>'required|string|email|max:255|unique:users',
        'password'=>'required|string|min:8',
        'confirm_password'=>'required|same:password',
    ]);

    if($validate->fails())
        {
            return response()->json([
                'status'=>false,
                'message'=>$validate->errors()
            ]);
        }

        $user=User::create([

            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
        ]);

        $token=$user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'status'=>true,
            'message'=>'User registered successfully',
            'token'=>$token
        ]);
  }

    public function loggedUser()
    {

    }

    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function login(Request $request)
    {
        $validate=Validator::make($request->all(),[
            'email'=>'required|string|email|max:255',
            'password'=>'required|string|min:8',
        ]);

        if($validate->fails())
            {
                return response()->json([
                    'status'=>false,
                    'message'=>$validate->errors()
                ]);
            }
            $result=[];
            $user=User::where('email',$request->email)->first();

            if(!$user || !Hash::check($request->password,$user->password))
                {
                    return response()->json([
                        'status'=>false,
                        'message'=>'Invalid credentials'
                    ]);
                }
                $result['user']=$user;

                $result['token']=$user->createToken('auth_tokern')->accessToken;

                return response()->json([
                    'status'=>true,
                    'message'=>'User logged in successfully',
                    'result'=>$result,

                ]);


    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
