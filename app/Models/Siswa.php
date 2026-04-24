<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Siswa extends Model
{
    protected $fillable = [
        'nis',
        'nisn',
        'nama',
        'jenis_kelamin',
        'kelas',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'foto',
        'tahun_ajaran',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    /**
     * Relasi ke kartu identitas yang dimiliki siswa.
     */
    public function kartus(): HasMany
    {
        return $this->hasMany(Kartu::class);
    }

    /**
     * Mendapatkan nama lengkap + kelas untuk display.
     */
    public function getNamaLengkapAttribute(): string
    {
        return "{$this->nama} ({$this->kelas})";
    }

    /**
     * Mendapatkan URL foto siswa atau placeholder.
     */
    public function getFotoUrlAttribute(): string
    {
        if ($this->foto) {
            return asset('storage/' . $this->foto);
        }

        return 'https://ui-avatars.com/api/?name=' . urlencode($this->nama) . '&background=3b82f6&color=fff&size=200';
    }
}
