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
            'hint'  => 'Foto testimoni dari konsumen untuk Rian (screenshot chat / foto serah terima motor; disarankan rasio 4:5 atau persegi). Beranda hanya menampilkan 4 foto aktif pertama menurut urutan.',
        ];
    }
}
