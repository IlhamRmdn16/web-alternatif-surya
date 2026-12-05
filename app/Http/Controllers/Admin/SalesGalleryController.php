<?php

namespace App\Http\Controllers\Admin;

use App\Models\Photo;

class SalesGalleryController extends PhotoController
{
    protected function group(): string { return Photo::GROUP_SALES; }

    protected function meta(): array
    {
        return [
            'title' => 'Galeri Sales Counter',
            'route' => 'admin.galeri-sales',
            'hint'  => 'Foto kegiatan / serah terima motor bersama Rian (tampil di halaman Tentang Sales Counter)',
        ];
    }
}
