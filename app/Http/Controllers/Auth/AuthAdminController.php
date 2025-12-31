<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthAdminController extends Controller
{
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

        if (Auth::guard('AdminLogin')->attempt(['username' => $request->email, 'password' => $request->password])) {

            $authUser = Auth::guard('AdminLogin')->user();

            return response()->json([
            'status' => true,
            'message' => 'user logged in successfully',
            'token' => $authAdmin->createToken('API Token')->plainTextToken,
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
