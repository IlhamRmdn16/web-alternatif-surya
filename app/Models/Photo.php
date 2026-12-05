<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Foto yang bisa ditambah/diganti dari admin, dikelompokkan per `group`:
 *  - testimonial : foto testimoni konsumen di beranda (maks. 4 yang tampil)
 *  - dealer      : galeri halaman Tentang Dealer
 *  - sales       : galeri halaman Tentang Sales Counter (Rian)
 */
class Photo extends Model
{
    public const GROUP_TESTIMONIAL = 'testimonial';
    public const GROUP_DEALER      = 'dealer';
    public const GROUP_SALES       = 'sales';

    protected $guarded = [];
    protected $casts = ['is_active' => 'boolean'];

    /** Foto aktif satu kelompok, urut sesuai "Urutan tampil". */
    public function scopeShown(Builder $q, string $group): Builder
    {
        return $q->where('group', $group)->where('is_active', true)->orderBy('sort')->orderBy('id');
    }
}
