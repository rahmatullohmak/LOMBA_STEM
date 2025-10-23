<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class Autentifikasi extends Controller
{

function login(Request $request)
    {
    Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'password' => 'required|min:6',
        ])->validate();


$hasil = User::where('name', $request->name)->first();

if (!$hasil) {
            return response()->json([
                'message' => 'nama tidak ditemukan',
                'status' => 'error',
            ], 404);
        }

        if (!Hash::check($request->password, $hasil->password)) {
            return response()->json([
                'message' => 'Password Salah',
                'status' => 'error',

            ], 404);
        }


$hasil->tokens()->where('name',$request->name )->delete();



   $token = $hasil->createToken($hasil->name);

   return ['token' => $token->plainTextToken,'nama'=> $hasil->name];

}

function logout(Request $request)
    {



        // echo $request->name;
        // return $request->user()->tokens()->delete();
$hasil = User::where('name', $request->name)->first();
        if (!$hasil) {
            return response()->json([
                'message' => 'nama tidak ditemukan',
                'status' => 'error',
            ], 404);
        }

        $hasil->tokens()->delete();

        return response()->json([
            'message' => 'Berhasil Logout',
            'status' => 'success',
        ]);
    }
    //     return response()->json([
    //         'message' => 'Berhasil Logout',
    //         'status' => 'success',
    //     ]);
    // }
}
