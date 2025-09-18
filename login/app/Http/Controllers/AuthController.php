<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    
    public function login(Request $request)
    {
        
        $validate = Validator::make($request->all(), [
            'id_card_number' => 'required|exists:users,id_card_number',
            'password' => 'required|min:8',
        ], [
            'id_card_number.required' => 'ID Card Number tidak boleh kosong.',
            'id_card_number.exists'   => 'ID Card Number belum terdaftar.',
            'password.required'       => 'Password tidak boleh kosong.',
            'password.min'            => 'Password minimal 8 karakter.',
        ]);

        if ($validate->fails()) {
            return response()->json($validate->errors(), 422);
        }

       
        if (!$token = Auth::guard('api')->attempt([
            'id_card_number' => $request->id_card_number,
            'password'       => $request->password
        ])) {
            return response()->json([
                'message' => 'ID Card Number or Password incorrect'
            ], 401);
        }

       
        $user = Auth::guard('api')->user();

        
        return response()->json([
            'name'       => $user->name,
            'born_date'  => $user->born_date,
            'gender'     => $user->gender,
            'address'    => $user->address,
            'token'      => $token,
            'regional'   => [
                'id'        => $user->regional_id,
                'province'  => $user->province,
                'district'  => $user->district,
            ]
        ], 200);
    }

    
    public function logout()
    {
        Auth::guard('api')->logout();
        return response()->json([
            'message' => 'Anda berhasil logout!'
        ], 200);
    }
}