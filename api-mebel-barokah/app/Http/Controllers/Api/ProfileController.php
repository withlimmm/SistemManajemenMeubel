<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\SysUser;

class ProfileController extends Controller
{
    // Update foto profil
    public function updateProfilePicture(Request $request)
    {
        $request->validate([
            'foto_profil' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $user = $request->user();
        $pelanggan = $user->pelanggan;

        $path = $request->file('foto_profil')->store('profile_pictures', 'public');

        // Update di sys_users dan mst_pelanggan
        $user->update(['foto_profil' => $path]);
        if ($pelanggan) {
            $pelanggan->update(['foto_profil' => $path]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Foto profil berhasil diperbarui',
            'data' => [
                'foto_profil_path' => $path,
                'foto_profil_url' => asset('storage/' . $path)
            ]
        ]);
    }

    // Update profil (nama, no hp, alamat, lat, lng)
    public function updateProfile(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:150',
            'no_whatsapp' => 'required|string|max:20',
            'alamat_lengkap' => 'nullable|string',
            'latitude' => 'nullable|string',
            'longitude' => 'nullable|string',
        ]);

        $user = $request->user();
        $pelanggan = $user->pelanggan;

        $user->update([
            'nama_lengkap' => $request->nama_lengkap,
            'no_whatsapp' => $request->no_whatsapp,
        ]);

        if ($pelanggan) {
            $pelanggan->update([
                'nama_lengkap' => $request->nama_lengkap,
                'no_whatsapp' => $request->no_whatsapp,
                'alamat_lengkap' => $request->alamat_lengkap ?? $pelanggan->alamat_lengkap,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Profil berhasil diperbarui',
            'data' => $user->load('pelanggan')
        ]);
    }

    // Change Password
    public function changePassword(Request $request)
    {
        $request->validate([
            'password_lama' => 'required|string',
            'password_baru' => 'required|string|min:6'
        ]);

        $user = $request->user();

        if (!Hash::check($request->password_lama, $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Password lama tidak sesuai'
            ], 400);
        }

        $user->update([
            'password' => Hash::make($request->password_baru)
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Password berhasil diubah'
        ]);
    }
}
