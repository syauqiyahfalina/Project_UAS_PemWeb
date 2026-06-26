@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-[#faf7f2] py-12">

<div class="container mx-auto px-6">

<h2 class="text-4xl font-bold text-center text-[#5d4632] mb-10">
Riwayat Pembayaran
</h2>

@if($pembayarans->count())

<div class="space-y-6">

@foreach($pembayarans as $bayar)

<div class="bg-white rounded-3xl shadow-lg p-8">

<div class="flex justify-between items-center">

<div>

<h3 class="text-xl font-bold">
{{ $bayar->pemesanan->paketFoto->nama_paket }}
</h3>

<p class="text-gray-500">
{{ $bayar->created_at->format('d M Y H:i') }}
</p>

</div>

<div>

@if($bayar->status_pembayaran=="Menunggu Verifikasi")

<span class="bg-blue-100 text-blue-700 px-4 py-2 rounded-full">
Menunggu Verifikasi
</span>

@elseif($bayar->status_pembayaran=="Lunas")

<span class="bg-green-100 text-green-700 px-4 py-2 rounded-full">
Lunas
</span>

@else

<span class="bg-red-100 text-red-700 px-4 py-2 rounded-full">
Ditolak
</span>

@endif

</div>

</div>

<hr class="my-5">

<div class="grid md:grid-cols-2 gap-4">

<div>

<p>ID Booking</p>

<b>{{ $bayar->pemesanan->id_pemesanan }}</b>

</div>

<div>

<p>Metode</p>

<b>{{ $bayar->metode_pembayaran }}</b>

</div>

<div>

<p>Total</p>

<b>Rp {{ number_format($bayar->jumlah_bayar,0,',','.') }}</b>

</div>

<div>

<p>Bukti Transfer</p>

@if($bayar->bukti_transfer)
<a href="{{ asset('storage/'.$bayar->bukti_transfer) }}"
target="_blank"
class="text-[#b59a7c] font-semibold">

Lihat Bukti

</a>
@else
<span class="text-gray-400 font-semibold">Belum Diunggah</span>
@endif

</div>

</div>

</div>

@endforeach

</div>

@else

<div class="bg-white rounded-3xl shadow-lg p-16 text-center">

<i class="fa-solid fa-receipt text-6xl text-[#b59a7c] mb-6"></i>

<h3 class="text-2xl font-bold">
Belum ada pembayaran
</h3>

<p class="text-gray-500 mt-3">
Silakan lakukan booking terlebih dahulu.
</p>

</div>

@endif

</div>

</div>

@endsection