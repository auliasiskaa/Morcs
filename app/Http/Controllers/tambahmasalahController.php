<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Masalah;
use Illuminate\Support\Facades\Auth;
use App\Models\Notification;
use App\Models\User;

class tambahmasalahController extends Controller
{
    /**
     * Tampilkan form tambah masalah
     */
    public function index()
    {
        $user = Auth::user();
        return view('dashboard.tambahmasalah', compact('user'));
    }

    /**
     * Simpan data baru (bisa multiple masalah sekaligus)
     */
    public function store(Request $request)
    {
        // Validasi untuk array masalah
        $validated = $request->validate([
            'masalah' => 'required|array|min:1',
            'masalah.*.tracker' => 'required|string',
            'masalah.*.submission_date' => 'required|date',
            'masalah.*.description' => 'nullable|string',
            'masalah.*.images.*' => 'nullable|image|mimes:jpg,jpeg,png,gif,svg|max:2048',
        ]);

        $user = Auth::user();

        foreach ($validated['masalah'] as $item) {
            $imagePaths = [];

            // Cek upload gambar
            if (isset($item['images'])) {
                foreach ($item['images'] as $image) {
                    $imagePaths[] = $image->store('uploads', 'public');
                }
            }

            // Simpan ke DB
            $issue = Masalah::create([
                'user_id'        => $user->id,
                'project'        => $user->name,
                'tracker'        => $item['tracker'],
                'submission_date'=> $item['submission_date'],
                'description'    => $item['description'] ?? null,
                'images'         => $imagePaths,
                'start_date'     => null,
                'due_date'       => null,
                'status'         => 'Belum selesai',
                'prioritas'      => 'Belum ditentukan',
            ]);

            // Kirim notifikasi ke admin
            $admins = User::where('role', 'admin')->get();
            foreach ($admins as $admin) {
                Notification::create([
                    'type' => 'App\Notifications\NewIssueNotification',
                    'notifiable_type' => User::class,
                    'notifiable_id' => $admin->id,
                    'data' => json_encode([
                        'message' => "Proyek '{$user->name}' - Masalah baru ditambahkan: " . $issue->tracker,
                    ]),
                ]);
            }
        }

        return redirect()->route('masalah.index')->with('success', 'Semua masalah berhasil ditambahkan!');
    }
}
