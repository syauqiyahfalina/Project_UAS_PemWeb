<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemesanan;
use App\Models\PaketFoto;
use App\Models\Fotografer;

class BookingController extends Controller
{
    public function create()
    {
        $daftarpaket = PaketFoto::all();
        $daftarfotografer = Fotografer::all();

        return view('booking', compact('daftarpaket', 'daftarfotografer'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'paket_id' => 'required|exists:paket_fotos,id',
            'fotografer_id' => 'required|exists:fotografers,id',
            'tanggal_booking' => 'required|date',
            'jam_booking' => 'required',
        ]);

        $paket = PaketFoto::findOrFail($request->paket_id);

        // Membuat kode booking otomatis
        $last = Pemesanan::latest('id')->first();

        if ($last) {
            $nomor = (int) substr($last->id_pemesanan, 3) + 1;
        } else {
            $nomor = 1;
        }

        $kode = 'PSN' . str_pad($nomor, 4, '0', STR_PAD_LEFT);

        Pemesanan::create([
            'id_pemesanan'     => $kode,
            'user_id'          => auth()->id(),
            'paket_foto_id'    => $request->paket_id,
            'fotografer_id'    => $request->fotografer_id,
            'tanggal_booking'  => $request->tanggal_booking,
            'jam_booking'      => $request->jam_booking,
            'total_biaya'      => $paket->harga,
            'status_pemesanan' => 'Pending',
        ]);

        return redirect()->back()->with('success', 'Booking berhasil dikirim.');
    }
}