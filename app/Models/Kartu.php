<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kartu extends Model
{
    protected $fillable = [
        'siswa_id',
        'desain_card_id',
        'status',
        'file_path',
        'generated_at',
        'printed_at',
    ];

    protected $casts = [
        'generated_at' => 'datetime',
        'printed_at' => 'datetime',
    ];

    /**
     * Relasi ke siswa pemilik kartu.
     */
    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    /**
     * Relasi ke desain card yang digunakan.
     */
    public function desainCard(): BelongsTo
    {
        return $this->belongsTo(DesainCard::class);
    }

    /**
     * Scope kartu yang sudah di-generate.
     */
    public function scopeGenerated($query)
    {
        return $query->where('status', 'generated');
    }

    /**
     * Scope kartu yang sudah dicetak.
     */
    public function scopePrinted($query)
    {
        return $query->where('status', 'printed');
    }

    /**
     * URL file kartu.
     */
    public function getFileUrlAttribute(): ?string
    {
        return $this->file_path ? asset('storage/' . $this->file_path) : null;
    }
}
