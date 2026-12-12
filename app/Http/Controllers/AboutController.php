<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use App\Support\About;

class AboutController extends Controller
{
    /** Tentang Dealer: isi halaman + galeri foto dealer (diatur di Admin). */
    public function __invoke()
    {
        return view('about', [
            'about'  => About::get(),
            'photos' => Photo::shown(Photo::GROUP_DEALER)->get(),
        ]);
    }
}
