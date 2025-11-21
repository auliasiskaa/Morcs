<?php

namespace App\Http\Controllers;

use App\Models\masalah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use GuzzleHttp\Client; // untuk API prediksi prioritas (dimatikan sementara)

class masalahController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $masalah = masalah::where('user_id', $user->id)
                    ->whereIn('status', ['Diproses', 'Belum selesai', 'revisi'])
                    ->orderBy('updated_at', 'desc')
                    ->get();

        return view('dashboard.masalah', compact('masalah'));
    }

    public function uploadImage(Request $request)
    {
        if ($request->hasFile('images')) {
            $paths = [];
            foreach ($request->file('images') as $file) {
                $path = $file->store('uploads', 'public');
                $paths[] = $path;
            }

            return response()->json(['paths' => $paths]);
        }

        return response()->json(['error' => 'No image uploaded'], 400);
    }

    public function show($id)
    {
        $masalah = masalah::findOrFail($id);
        return view('dashboard.detail', compact('masalah'));
    }

    public function showAdmin($id)
    {
        $masalah = masalah::findOrFail($id);

        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $notifications = auth()->user()->notifications()->whereNull('read_at')->get();

        return view('dashboardadmin.detailadmin', compact('masalah', 'notifications'));
    }

    // API prioritas (dimatikan untuk sementara, tetap ada jika nanti mau dipakai)
    public function getPrioritas($deskripsi)
    {
        return 'API dimatikan sementara';
    }

    public function updateAdmin(Request $request, $id)
    {
        $masalah = masalah::findOrFail($id);

        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'start_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|string|in:Belum selesai,Diproses,Selesai,revisi',
        ]);

        $startDate = Carbon::parse($request->start_date);
        $dueDate = Carbon::parse($request->due_date);

        // Hitung selisih hari untuk otomatisasi prioritas
        $selisihHari = $startDate->diffInDays($dueDate);

        if ($selisihHari <= 7) {
            $prioritas = 'P1';
        } elseif ($selisihHari <= 14) {
            $prioritas = 'P2';
        } else {
            $prioritas = 'P3';
        }

        // Update masalah
        $masalah->update([
            'start_date' => $request->start_date,
            'due_date' => $request->due_date,
            'status' => $request->status,
            'prioritas' => $prioritas, // otomatis terisi
        ]);

        // Notifikasi ke user
        $notificationData = [
            'message' => "Masalah '{$masalah->tracker}' telah diupdate oleh admin. Status: {$request->status}, Prioritas: {$prioritas}",
            'start_date' => $request->start_date,
            'due_date' => $request->due_date,
            'status' => $request->status,
            'prioritas' => $prioritas,
        ];

        $masalah->user->notifications()->create([
            'notifiable_id' => $masalah->user_id,
            'notifiable_type' => get_class($masalah->user),
            'type' => 'App\Notifications\AdminUpdateNotification',
            'data' => $notificationData,
        ]);

        // Notifikasi tanggal mulai
        $masalah->user->notifications()->create([
            'notifiable_id' => $masalah->user_id,
            'notifiable_type' => get_class($masalah->user),
            'type' => 'App\Notifications\NewIssueNotification',
            'data' => [
                'message' => "Tanggal mulai untuk masalah '{$masalah->tracker}' telah ditetapkan pada {$startDate->format('d/m/Y')}.",
            ],
        ]);

        // Notifikasi tanggal selesai
        $masalah->user->notifications()->create([
            'notifiable_id' => $masalah->user_id,
            'notifiable_type' => get_class($masalah->user),
            'type' => 'App\Notifications\NewIssueNotification',
            'data' => [
                'message' => "Tanggal selesai untuk masalah '{$masalah->tracker}' telah ditetapkan pada {$dueDate->format('d/m/Y')}.",
            ],
        ]);

        return redirect()->route('admin.masalah.show', $id)->with('success', 'Data berhasil diperbarui dengan prioritas otomatis!');
    }

    public function edit($id)
    {
        $data = masalah::findOrFail($id);
        $user = Auth::user();
        return view('dashboard.edit', compact('data', 'user'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'project' => 'required|string',
            'tracker' => 'required|string',
            'submission_date' => 'required|date',
            'description' => 'nullable|string',
            'images.*' => 'nullable|file|mimes:jpg,jpeg,png,gif,svg|max:2048',
        ]);

        $data = masalah::findOrFail($id);

        if ($data->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $data->project = Auth::user()->name;
        $data->tracker = $request->tracker;
        $data->submission_date = $request->submission_date;
        $data->description = $request->description;

        $imagePaths = $data->images ?? [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imagePaths[] = $image->store('uploads', 'public');
            }
        }

        $data->images = $imagePaths;
        $data->save();

        return redirect()->route('masalah.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function updateStatus(Request $request, $id)
    {
        $masalah = masalah::findOrFail($id);

        $request->validate([
            'status' => 'required|string',
        ]);

        $masalah->update([
            'status' => $request->status,
        ]);

        $notificationData = [
            'message' => "Status masalah '{$masalah->tracker}' telah diubah menjadi '{$request->status}'.",
        ];

        $masalah->user->notifications()->create([
            'notifiable_id' => $masalah->user_id,
            'notifiable_type' => get_class($masalah->user),
            'type' => 'App\Notifications\StatusUpdateNotification',
            'data' => $notificationData,
        ]);

        return redirect()->route('projekadmin.index')->with('success', 'Status berhasil diperbarui!');
    }

    public function updateUserStatus(Request $request, $id)
    {
        $masalah = masalah::findOrFail($id);

        if ($masalah->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'status' => 'required|string|in:revisi',
        ]);

        $masalah->update([
            'status' => $request->status,
        ]);

        $admins = \App\Models\User::where('role', 'admin')->get();
        
        foreach ($admins as $admin) {
            $admin->notifications()->create([
                'notifiable_id' => $admin->id,
                'notifiable_type' => get_class($admin),
                'type' => 'App\Notifications\StatusRevisiNotification',
                'data' => [
                    'message' => "Status masalah '{$masalah->tracker}' telah diubah menjadi 'revisi' oleh {$masalah->user->name}",
                    'masalah_id' => $masalah->id,
                    'user_name' => $masalah->user->name,
                    'tracker' => $masalah->tracker,
                ],
            ]);
        }

        return redirect()->route('masalah.show', $id)->with('success', 'Status berhasil diubah menjadi revisi!');
    }

    public function deleteImage(Request $request, $id)
    {
        $data = masalah::findOrFail($id);
        $images = $data->images ?? [];

        $toDelete = $request->input('path');

        if (($key = array_search($toDelete, $images)) !== false) {
            Storage::disk('public')->delete($toDelete);
            unset($images[$key]);
            $data->images = array_values($images);
            $data->save();

            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false, 'message' => 'Gambar tidak ditemukan']);
    }
}