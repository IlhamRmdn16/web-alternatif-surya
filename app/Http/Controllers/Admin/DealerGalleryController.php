<?php

namespace App\Http\Controllers\Admin;

use App\Models\Photo;

class DealerGalleryController extends PhotoController
{
    protected function group(): string { return Photo::GROUP_DEALER; }

    protected function meta(): array
    {
        return [
            'title' => 'Galeri Tentang Dealer',
            'route' => 'admin.galeri-dealer',
            'hint'  => 'Foto dealer / showroom / bengkel (tampil di halaman Tentang Dealer)',
        ];
    }
}
