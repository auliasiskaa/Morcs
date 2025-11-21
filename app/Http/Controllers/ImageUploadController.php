<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ImageUploadController extends Controller
{
    public function upload(Request $request)
    {
        if ($request->hasFile('images')) {
    foreach ($request->file('images') as $file) {
        $path = $file->store('uploads', 'public');
        // Simpan path ke database jika diperlukan, contoh:
        // MasalahImage::create(['masalah_id' => $masalah->id, 'path' => $path]);
            }
        }
    }
}
