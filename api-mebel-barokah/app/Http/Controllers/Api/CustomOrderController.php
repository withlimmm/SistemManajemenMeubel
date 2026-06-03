<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TrxRequestModel;
use Illuminate\Http\Request;

class CustomOrderController extends Controller
{
    public function index(Request $request)
    {
        $pelanggan = $request->user()->pelanggan;
        $requests = TrxRequestModel::where('id_pelanggan', $pelanggan->id_pelanggan)
                                   ->orderBy('created_at', 'desc')
                                   ->get();

        $requests->transform(function ($item) {
            if ($item->gambar_referensi) {
                $item->gambar_url = asset('storage/' . $item->gambar_referensi);
            }
            return $item;
        });

        return response()->json([
            'status' => 'success',
            'data' => $requests
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul_request' => 'required|string|max:255',
            'catatan_desain' => 'required|string',
            'gambar_referensi' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $pelanggan = $request->user()->pelanggan;

        $path = null;
        if ($request->hasFile('gambar_referensi')) {
            $path = $request->file('gambar_referensi')->store('request_custom', 'public');
        }

        $requestModel = TrxRequestModel::create([
            'id_pelanggan' => $pelanggan->id_pelanggan,
            'judul_request' => $request->judul_request,
            'catatan_desain' => $request->catatan_desain,
            'gambar_referensi' => $path,
            'tgl_request' => now(),
            'status_revisi' => 'Menunggu Persetujuan'
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Request custom mebel berhasil dikirim. Menunggu admin mereview.',
            'data' => $requestModel
        ], 201);
    }
}
