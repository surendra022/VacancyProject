<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Response;

class AuthController extends Controller
{
    public function signup(Request $request)
    {
        $validateUser = Validator::make(
            $request->all(),
            [
                'first_name' => 'required',
                'middle_name' => 'nullable',
                'last_name' => 'required',
                'phone_no' => 'required',
                'gender' => 'required',
                'email' => 'required|email|unique:ci_erp_users,email',
            ]
        );

        if ($validateUser->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'validation error',
                'errors' => $validateUser->errors()->all()
            ], 401);
        }

        $user = User::create([
            'username' => $request->email,
            'user_type' => 'applicant',
            'first_name' => $request->first_name,
            'middle_name' => $request->middle_name,
            'last_name' => $request->last_name,
            'phone_no' => $request->phone,
            'gender' => $request->gender,
            'email' => $request->email,
            'password' => Hash::make('user@123')  
        ]);

        return response()->json([
            'status' => true,
            'message' => 'user registered successfully',
            'user' => $user
        ], 200);
    }

    public function login(Request $request)
    {
        $validateUser = Validator::make(
            $request->all(),
            [
                'email' => 'required|string',
                'password' => 'required'
            ]
        );

        if ($validateUser->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'validation error',
                'errors' => $validateUser->errors()->all()
            ], 401);
        }

        if (Auth::guard('vacancyapi')->attempt(['username' => $request->email, 'password' => $request->password])) {

            $authUser = Auth::guard('vacancyapi')->user();

            return response()->json([
            'status' => true,
            'message' => 'user logged in successfully',
            'token' => $authUser->createToken('API Token')->plainTextToken,
            'token_type' => 'Bearer',
            'user' => [
                'user_type' => $authUser->user_type,
                'username' => $authUser->username,
                'phone_no'    => $authUser->phone_no,
                'first_name'    => $authUser->first_name,
                'middle_name'    => $authUser->middle_name,
                'last_name'    => $authUser->last_name,
                'gender' => $authUser->gender,
                'email'    => $authUser->email,
                
            ]
            
        ], 200);
        }

        return response()->json([
            'status' => false,
            'message' => 'Invalid credentials'
        ], 401);
    }
}
