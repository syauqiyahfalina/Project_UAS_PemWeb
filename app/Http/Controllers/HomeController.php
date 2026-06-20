<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PaketFoto;
use App\Models\Fotografer;

class HomeController extends Controller
{
    public function index()
    {
        return view('welcome');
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