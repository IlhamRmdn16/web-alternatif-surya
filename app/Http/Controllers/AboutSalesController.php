<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use App\Support\AboutSales;

class AboutSalesController extends Controller
{
    public function __invoke()
    {
        return view('about-sales', [
            'about'  => AboutSales::get(),
            'photos' => Photo::shown(Photo::GROUP_SALES)->get(),
        ]);
    }
}
