<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\masalah;

class projekadminController extends Controller
{
    public function index()
    {
        // Cek role admin
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        // Urutkan berdasarkan waktu terakhir diperbarui
        $masalah = masalah::orderBy('updated_at', 'desc')->get();

        // Ambil 5 notifikasi untuk admin yang belum dibaca
        $notifications = auth()->user()->notifications()->whereNull('read_at')->orderBy('created_at', 'desc')->take(5)->get();

        // Ambil 5 issue terbaru (opsional, tetap pakai created_at untuk ini)
        $recentIssues = masalah::orderBy('created_at', 'desc')->take(5)->get();

        return view('dashboardadmin.projekadmin', compact('masalah', 'recentIssues', 'notifications'));
    }

}
