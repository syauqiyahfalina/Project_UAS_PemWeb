<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemesanan;
use App\Models\PaketFoto;
use App\Models\Fotografer;
use App\Models\Pelanggan;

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
            'nama_pelanggan' => 'required|string|max:100',
            'no_hp' => 'required|string|max:15',
            'paket_id' => 'required|exists:paket_fotos,id',
            'fotografer_id' => 'required|exists:fotografers,id',
            'tanggal_booking' => 'required|date|after_or_equal:today|before_or_equal:+1 year',
            'jam_booking' => 'required',
            'catatan' => 'nullable|string',
        ]);

        // Simpan/update profil pelanggan dari user yang sedang login
        $pelanggan = Pelanggan::where('user_id', auth()->id())->first();
        if ($pelanggan) {
            $pelanggan->update([
                'nama_pelanggan' => $request->nama_pelanggan,
                'nomor_telepon' => $request->no_hp,
            ]);
        } else {
            Pelanggan::create([
                'user_id' => auth()->id(),
                'nama_pelanggan' => $request->nama_pelanggan,
                'email' => auth()->user()->email,
                'nomor_telepon' => $request->no_hp,
                'alamat' => '-',
            ]);
        }

        $paket = PaketFoto::findOrFail($request->paket_id);

        // Membuat kode booking otomatis
        $last = Pemesanan::latest('id')->first();

        if ($last) {
            $nomor = (int) substr($last->id_pemesanan, 3) + 1;
        } else {
            $nomor = 1;
        }

        $kode = 'PSN' . str_pad($nomor, 4, '0', STR_PAD_LEFT);

        $pemesanan = Pemesanan::create([
            'id_pemesanan' => $kode,
            'user_id' => auth()->id(),
            'paket_foto_id' => $request->paket_id,
            'fotografer_id' => $request->fotografer_id,
            'tanggal_booking' => $request->tanggal_booking,
            'jam_booking' => $request->jam_booking,
            'total_biaya' => $paket->harga,
            'status_pemesanan' => 'Pending',
            'catatan' => $request->catatan,
        ]);     

        return redirect()->route('pembayaran.show', $pemesanan->id);
    }
}