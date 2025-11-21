<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\masalah;

class projekController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $masalah = $user->masalah()
                        ->where('status', 'Selesai')
                        ->orderBy('updated_at', 'desc')
                        ->get();

        return view('dashboard.projek', compact('masalah'));
    }
}

