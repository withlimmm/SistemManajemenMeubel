<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PenggunaController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'active');
        
        $query = \App\Models\SysUser::query();
        
        if ($status === 'trashed') {
            $query->onlyTrashed();
        }

        $penggunas = $query->latest()->paginate(10);
        
        return view('admin.pengguna.index', compact('penggunas', 'status'));
    }

    public function destroy($id_user)
    {
        $user = \App\Models\SysUser::findOrFail($id_user);
        
        // Prevent deleting yourself
        if (auth()->id() == $user->id_user) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();
        
        return back()->with('success', 'Pengguna berhasil dihapus (soft delete).');
    }

    public function restore($id_user)
    {
        $user = \App\Models\SysUser::withTrashed()->findOrFail($id_user);
        $user->restore();
        
        return back()->with('success', 'Pengguna berhasil dipulihkan.');
    }

    public function forceDelete($id_user)
    {
        $user = \App\Models\SysUser::withTrashed()->findOrFail($id_user);
        
        if (auth()->id() == $user->id_user) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->forceDelete();
        
        return back()->with('success', 'Pengguna berhasil dihapus secara permanen.');
    }
}
