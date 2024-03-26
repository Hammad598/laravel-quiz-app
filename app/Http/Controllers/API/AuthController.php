<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Validator;
use Laravel\Sanctum\TransientToken;
use Illuminate\Support\Facades\Auth;
class AuthController extends Controller
{
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);
   
        if($validator->fails()){

            return Response(['message' => $validator->errors()],401);
        }
        $credentials = $request->except('_token');
        if(Auth::attempt($credentials)){

            $user = Auth::user(); 
            $token =  $user->createToken('MyApp')->plainTextToken; 
            return Response(['token' => $token],200);  //forpostmen
            // return redirect()->route('dashboard');

        }

        return Response(['message' => 'email or password wrong'],401);
    }
}
