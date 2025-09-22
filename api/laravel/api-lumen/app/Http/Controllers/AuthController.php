<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function register(Request $request){
       $data = [
        'email' => $request->input('email'),
        'password' => $request->input('password'),
        'level' => 'customer',
        'api_token' => '123456',
        'status' => '1',
        'relation' => $request->input('email'),
       ];

       User::create($data);

       return response()->json($data);
    }

    public function login(Request $request) {
        $email = $request->input('email');
        $password = $request->input('password');

        $user = User::where('email', $email)->first();

        if ($user->password === $password) {
            $token = Str::random(40);

            $user->update([
                'api_token' => $token
            ]);

            return response()->json([
                'pesan' => 'Login berhasil',
                'token' => $token,
                'data' => $user
            ]);
        } else {
            return response()->json([
                'pesan' => 'Login gagal',
                'data' => '',
            ]);
        }
    }
}
