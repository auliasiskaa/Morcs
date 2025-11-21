<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Masalah extends Model
{
    use HasFactory;

    // Nama tabel jika berbeda dari konvensi 'masalahs'
    protected $table = 'tambahmasalah';

    
    // Kolom yang boleh diisi massal

    protected $fillable = [
        'project',
        'tracker',
        'submission_date',
        'start_date',
        'due_date',
        'description',
        'images', // tambahkan ini untuk menyimpan array path image
        'status',
        'user_id',
        'prioritas',
    ];

    // Cast kolom 'images' sebagai array (disimpan dalam bentuk JSON di database)
    protected $casts = [
        'images' => 'array',
        'submission_date' => 'date',
        'start_date' => 'date',
        'due_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
