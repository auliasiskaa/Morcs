<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Masalah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class dataclientController extends Controller
{
    // List client (role: user)
    public function index()
    {
        $clients = User::where('role', 'user')->latest()->paginate(15);

        // 5 masalah terbaru
        $recentIssues = Masalah::latest()->take(5)->get();

        // Notifikasi belum dibaca (aman kalau belum login)
        $notifications = auth()->check()
            ? auth()->user()->notifications()->whereNull('read_at')->get()
            : collect();

        return view('dashboardadmin.DataClient.dataclient', compact('clients', 'recentIssues', 'notifications'));
    }

    // Form tambah client
    public function create()
    {
        $notifications = auth()->check()
            ? auth()->user()->notifications()->whereNull('read_at')->get()
            : collect();

        return view('dashboardadmin.DataClient.tambahclient', compact('notifications'));
    }

    // Simpan client baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            // tingkat 1: jenis fasilitas
            'facility_type' => ['required', Rule::in(['rumah_sakit', 'klinik', 'puskesmas'])],
            // tingkat 2: wajib kalau pilih rumah_sakit
            'hospital_type' => [
                Rule::requiredIf(fn() => $request->input('facility_type') === 'rumah_sakit'),
                'nullable',
                Rule::in(['swasta', 'negeri', 'bumn', 'internasional'])
            ],
            'password' => ['required', 'string', 'min:6'],
        ]);

        // Opsional: isi kolom 'status' lama untuk kompatibilitas tampilan yang masih refer ke 'status'
        $statusLegacy = match ($validated['facility_type']) {
            'rumah_sakit' => $validated['hospital_type'] ?? 'rumah_sakit',
            'klinik' => 'klinik',
            'puskesmas' => 'puskesmas',
            default => null
        };

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
            'facility_type' => $validated['facility_type'],
            'hospital_type' => $validated['hospital_type'] ?? null,
            'status' => $statusLegacy, // kalau mau dipakai di tempat lain
        ]);

        return redirect()->route('dataclient.index')->with('success', 'Client berhasil ditambahkan.');
    }

    // Form edit
    public function edit($id)
    {
        $client = User::findOrFail($id);
        $notifications = auth()->check()
            ? auth()->user()->notifications()->whereNull('read_at')->get()
            : collect();

        return view('dashboardadmin.DataClient.editclient', compact('client', 'notifications'));
    }

    // Update client
    public function update(Request $request, $id)
    {
        $client = User::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($client->id)],
            'facility_type' => ['required', Rule::in(['rumah_sakit', 'klinik', 'puskesmas'])],
            'hospital_type' => [
                Rule::requiredIf(fn() => $request->input('facility_type') === 'rumah_sakit'),
                'nullable',
                Rule::in(['swasta', 'negeri', 'bumn', 'internasional'])
            ],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $client->name = $validated['name'];
        $client->email = $validated['email'];
        $client->facility_type = $validated['facility_type'];
        $client->hospital_type = $validated['hospital_type'] ?? null;

        if (!empty($validated['password'])) {
            $client->password = Hash::make($validated['password']);
        }

        // sinkronisasi kolom 'status' lama (opsional)
        $client->status = match ($client->facility_type) {
            'rumah_sakit' => $client->hospital_type ?? 'rumah_sakit',
            'klinik' => 'klinik',
            'puskesmas' => 'puskesmas',
            default => $client->status,
        };

        $client->save();

        return redirect()->route('dataclient.index')->with('success', 'Data client berhasil diperbarui.');
    }

    // Hapus client
    public function destroy($id)
    {
        $client = User::findOrFail($id);
        $client->delete();

        return redirect()->route('dataclient.index')->with('success', 'Data client berhasil dihapus.');
    }
}
