<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Notification extends Model
{
    use HasFactory, Notifiable;

    // Kolom yang dapat diisi
    protected $fillable = [
        'notifiable_id', // ID dari entitas yang menerima notifikasi
        'notifiable_type', // Tipe dari entitas yang menerima notifikasi
        'type', // Tipe notifikasi
        'data', // Data notifikasi dalam format JSON
        'read_at', // Waktu dibaca
    ];

    // Jika Anda menggunakan polymorphic relationships, Anda bisa menambahkan ini
    protected $table = 'notifications';

    // Jika Anda ingin mengakses notifiable model
    public function notifiable()
    {
        return $this->morphTo();
    }
}
