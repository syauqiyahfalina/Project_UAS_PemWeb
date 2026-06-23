<?php

namespace App\Http\Controllers;

use App\Models\PaketFoto;
use App\Models\Fotografer;

class HomeController extends Controller
{
    public function index()
    {
        $daftarpaket = PaketFoto::all();
        $daftarfotografer = Fotografer::all();

        return view('welcome', compact(
            'daftarpaket',
            'daftarfotografer'
        ));
    }

    public function tentang()
    {
        return view('tentang');
    }

    public function paket()
    {
        $daftarpaket = PaketFoto::all();

        return view('paket', compact('daftarpaket'));
    }

    public function fotografer()
    {
        $daftarfotografer = Fotografer::all();

        return view('fotografer', compact('daftarfotografer'));
    }
}