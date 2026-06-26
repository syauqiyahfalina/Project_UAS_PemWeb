<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemesanan;
use App\Models\Pembayaran;

class PembayaranController extends Controller
{
    /**
     * Menampilkan daftar pembayaran user
     */
    public function index()
    {
        $pembayarans = Pembayaran::with('pemesanan.paketFoto')
            ->whereHas('pemesanan', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->latest()
            ->get();

        return view('riwayat', compact('pembayarans'));
    }

    /**
     * Menampilkan halaman pembayaran
     */
    public function show($id)
    {
        $pemesanan = Pemesanan::with([
            'paketFoto',
            'fotografer',
        ])->findOrFail($id);

        return view('pembayaran', compact('pemesanan'));
    }

    /**
     * Menyimpan pembayaran
     */
    public function store(Request $request, $id)
    {
        $request->validate([
            'metode' => 'required',
            'bukti' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $pemesanan = Pemesanan::findOrFail($id);

        $path = $request->file('bukti')->store('pembayaran', 'public');

        // Generate kode pembayaran otomatis (BYRxxxx)
        $last = Pembayaran::latest('id')->first();
        if ($last) {
            $nomor = (int) substr($last->id_pembayaran, 3) + 1;
        } else {
            $nomor = 1;
        }
        $kode = 'BYR' . str_pad($nomor, 4, '0', STR_PAD_LEFT);

        Pembayaran::create([
            'id_pembayaran'      => $kode,
            'pemesanan_id'       => $pemesanan->id,
            'jumlah_bayar'       => $pemesanan->total_biaya,
            'metode_pembayaran'  => $request->metode,
            'bukti_transfer'     => $path,
            'status_pembayaran'  => 'Menunggu Verifikasi',
        ]);

        $pemesanan->update([
            'status_pemesanan' => 'Menunggu Verifikasi',
        ]);

        return redirect()
            ->route('pembayaran.show', $pemesanan->id)
            ->with('success', 'Pembayaran berhasil dikirim dan sedang menunggu verifikasi admin.');
    }
}