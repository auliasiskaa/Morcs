<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Models\masalah; // Pastikan untuk mengimpor model masalah

class profileadminController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Ambil 5 masalah terbaru untuk notifikasi
        $recentIssues = masalah::orderBy('created_at', 'desc')->take(5)->get();
        // Ambil notifikasi untuk admin
        $notifications = auth()->user()->notifications()->whereNull('read_at')->get(); // Ambil notifikasi yang belum dibaca

        // Kirim data ke view
        return view('dashboardadmin.profileadmin', compact('user', 'recentIssues', 'notifications'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users')->ignore($user->id),
            ],
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return redirect()->route('profileadmin.index')->with('success', 'Profile berhasil diperbarui!');
    }

    public function updateImage(Request $request)
    {
        $request->validate([
            'profile_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = Auth::user();

        // Hapus gambar lama jika ada
        if ($user->profile_image) {
            Storage::delete('public/profile_images/' . $user->profile_image);
        }

        // Upload gambar baru
        $image = $request->file('profile_image');
        $imageName = time() . '_' . $user->id . '.' . $image->getClientOriginalExtension();
        
        // Simpan ke storage/app/public/profile_images
        $image->storeAs('public/profile_images', $imageName);

        // Update database
        $user->update([
            'profile_image' => $imageName
        ]);

        return redirect()->route('profileadmin.index')->with('success', 'Profile image berhasil diperbarui!');
    }

    public function deleteImage()
    {
        $user = Auth::user();

        if ($user->profile_image) {
            // Hapus file dari storage
            Storage::delete('public/profile_images/' . $user->profile_image);
            
            // Update database
            $user->update([
                'profile_image' => null
            ]);

            return redirect()->route('profileadmin.index')->with('success', 'Profile image berhasil dihapus!');
        }

        return redirect()->route('profileadmin.index')->with('error', 'Tidak ada profile image untuk dihapus!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai.']);
        }

        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        return redirect()->route('profileadmin.index')->with('success', 'Password berhasil diubah!');
    }
}
