<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Kolom yang boleh di-mass assign.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'profile_image',
        // kolom fasilitas (baru)
        'facility_type',   // rumah_sakit | klinik | puskesmas
        'hospital_type',   // swasta | negeri | bumn | internasional (nullable)
        // kolom legacy (opsional, untuk kompatibilitas tampilan lama)
        'status',
    ];

    /**
     * Kolom tersembunyi saat serialisasi.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Cast atribut.
     * (Tetap gunakan style method agar kompatibel dengan stub Laravel terbaru)
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Helpers role.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    /**
     * Relasi: satu user banyak masalah.
     */
    public function masalah()
    {
        return $this->hasMany(Masalah::class);
    }

    /**
     * Accessor: URL gambar profil (attribute-style).
     * Pakai: $user->profile_image_url
     */
    public function getProfileImageUrlAttribute(): string
    {
        if (!empty($this->profile_image)) {
            return asset('storage/profile_images/' . ltrim($this->profile_image, '/'));
        }
        return 'https://png.pngtree.com/png-vector/20230316/ourmid/pngtree-admin-and-customer-service-job-vacancies-vector-png-image_6650726.png';
    }

    /**
     * Method lama (untuk kompatibilitas code existing).
     * Pakai: $user->getProfileImageUrl()
     */
    public function getProfileImageUrl(): string
    {
        return $this->profile_image_url; // delegasi ke accessor di atas
    }

    /**
     * Accessor label fasilitas untuk tampilan.
     * Pakai: $user->facility_label
     */
    public function getFacilityLabelAttribute(): string
    {
        $facility = $this->facility_type;
        $hospital = $this->hospital_type;

        if ($facility === 'rumah_sakit') {
            return match ($hospital) {
                'swasta'        => 'Rumah Sakit Swasta',
                'negeri'        => 'Rumah Sakit Negeri',
                'bumn'          => 'Rumah Sakit BUMN',
                'internasional' => 'Rumah Sakit Internasional',
                default         => 'Rumah Sakit',
            };
        }

        if ($facility === 'klinik') {
            return 'Klinik';
        }

        if ($facility === 'puskesmas') {
            return 'Puskesmas';
        }

        // fallback ke kolom legacy 'status' jika ada
        return ucfirst($this->status ?? '—');
    }

    /**
     * Accessor kelas badge bootstrap untuk tampilan.
     * Pakai: $user->facility_badge_class
     */
    public function getFacilityBadgeClassAttribute(): string
    {
        $facility = $this->facility_type;
        $hospital = $this->hospital_type;

        return match (true) {
            $facility === 'rumah_sakit' && $hospital === 'swasta'        => 'bg-primary',
            $facility === 'rumah_sakit' && $hospital === 'negeri'        => 'bg-success',
            $facility === 'rumah_sakit' && $hospital === 'bumn'          => 'bg-warning text-dark',
            $facility === 'rumah_sakit' && $hospital === 'internasional' => 'bg-info text-dark',
            $facility === 'klinik'                                       => 'bg-secondary',
            $facility === 'puskesmas'                                    => 'bg-dark',
            default                                                      => 'bg-secondary',
        };
    }
}
