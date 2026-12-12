<?php

namespace App\Http\Controllers\Admin;

use App\Models\Photo;

class TestimonialController extends PhotoController
{
    protected function group(): string { return Photo::GROUP_TESTIMONIAL; }

    protected function meta(): array
    {
        return [
            'title' => 'Testimoni untuk Rian',
            'route' => 'admin.testimonials',
            'hint'  => 'Foto testimoni dari konsumen untuk Rian (screenshot chat / foto serah terima motor; disarankan rasio 4:5 atau persegi). Format JPG, PNG, atau WebP. Beranda menampilkan 4 foto aktif pertama (di HP 2 foto), halaman Tentang Rian menampilkan hingga 8 foto.',
        ];
    }
}
