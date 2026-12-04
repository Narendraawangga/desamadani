<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * SQL-backed gallery photo item displayed on /descan Galeri Dokumentasi & Potensi modal
 * and managed by Master Admin BPS and Admin Desa per category subheading.
 */
class DescanGaleriItem extends Model
{
    protected $table = 'descan_galeri_items';

    protected $fillable = [
        'uid',
        'cat',
        'desa',
        'desa_key',
        'title',
        'desc',
        'img',
        'badge',
        'sort_order',
        'updated_by',
    ];

    /**
     * Convert this database record into the frontend/API payload format.
     *
     * @return array<string, mixed>
     */
    public function toApiArray(): array
    {
        return [
            'id' => $this->uid,
            'cat' => $this->cat,
            'desa' => $this->desa,
            'desa_key' => $this->desa_key,
            'title' => $this->title,
            'desc' => $this->desc,
            'img' => $this->img,
            'badge' => $this->badge,
            'updated_at' => $this->updated_at?->format('d M Y H:i'),
        ];
    }
}
