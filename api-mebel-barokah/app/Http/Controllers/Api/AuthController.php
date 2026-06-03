<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SysUser;
use App\Models\MstPelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|string|unique:sys_users,username',
            'email' => 'required|email|unique:sys_users,email',
            'password' => 'required|string|min:6',
            'nama_lengkap' => 'required|string',
            'no_whatsapp' => 'required|string',
            'alamat_lengkap' => 'required|string',
        ]);

        $user = SysUser::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'nama_lengkap' => $request->nama_lengkap,
            'no_whatsapp' => $request->no_whatsapp,
            'role' => 'pelanggan'
        ]);

        $pelanggan = MstPelanggan::create([
            'id_user' => $user->id_user,
            'nama_lengkap' => $request->nama_lengkap,
            'no_whatsapp' => $request->no_whatsapp,
            'alamat_lengkap' => $request->alamat_lengkap,
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'message' => 'Registrasi berhasil',
            'data' => [
                'user' => $user,
                'pelanggan' => $pelanggan,
                'token' => $token
            ]
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = SysUser::where('username', $request->login)
                       ->orWhere('email', $request->login)
                       ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'login' => ['Kredensial yang diberikan salah.'],
            ]);
        }

        if ($user->role !== 'pelanggan') {
            return response()->json(['message' => 'Hanya pelanggan yang dapat login melalui aplikasi ini.'], 403);
        }

        $token = $user->createToken('auth_token')->plainTextToken;
        $user->load('pelanggan');

        return response()->json([
            'status' => 'success',
            'message' => 'Login berhasil',
            'data' => [
                'user' => $user,
                'token' => $token
            ]
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Logout berhasil'
        ]);
    }

    public function profile(Request $request)
    {
        $user = $request->user()->load('pelanggan');
        
        return response()->json([
            'status' => 'success',
            'data' => $user
        ]);
    }
}
