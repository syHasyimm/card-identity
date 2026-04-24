<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DesainCard extends Model
{
    protected $fillable = [
        'nama',
        'deskripsi',
        'orientasi',
        'background_depan',
        'background_belakang',
        'warna_primary',
        'warna_secondary',
        'warna_teks',
        'nama_sekolah',
        'logo_sekolah',
        'logo_nisn',
        'logo_dapodik',
        'alamat_sekolah',
        'konfigurasi',
        'is_active',
    ];

    protected $casts = [
        'konfigurasi' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Relasi ke kartu yang menggunakan desain ini.
     */
    public function kartus(): HasMany
    {
        return $this->hasMany(Kartu::class);
    }

    /**
     * Scope untuk desain yang aktif.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * URL background depan atau null.
     */
    public function getBackgroundDepanUrlAttribute(): ?string
    {
        return $this->background_depan ? asset('storage/' . $this->background_depan) : null;
    }

    /**
     * URL background belakang atau null.
     */
    public function getBackgroundBelakangUrlAttribute(): ?string
    {
        return $this->background_belakang ? asset('storage/' . $this->background_belakang) : null;
    }

    public function getLogoSekolahUrlAttribute(): ?string
    {
        return $this->logo_sekolah ? asset('storage/' . $this->logo_sekolah) : null;
    }

    public function getLogoNisnUrlAttribute(): ?string
    {
        return $this->logo_nisn ? asset('storage/' . $this->logo_nisn) : null;
    }

    public function getLogoDapodikUrlAttribute(): ?string
    {
        return $this->logo_dapodik ? asset('storage/' . $this->logo_dapodik) : null;
    }
}
