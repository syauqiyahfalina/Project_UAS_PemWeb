@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-[#faf7f2] py-12">

    <div class="container mx-auto px-6">

        <h2 class="text-4xl font-bold text-center text-[#5d4632] mb-10">
            Pembayaran
        </h2>

        @if(session('success'))
            <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-5 py-4 rounded-xl">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('pembayaran.store',$pemesanan->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="grid lg:grid-cols-3 gap-8">

                {{-- LEFT --}}
                <div class="lg:col-span-2">

                    <div class="bg-white rounded-3xl shadow-lg p-8">

                        @if($pemesanan->status_pemesanan == 'Pending')
                            <h3 class="text-2xl font-bold mb-8">
                                Pilih Metode Pembayaran
                            </h3>

                            <div class="space-y-5">
                                <label class="flex items-center justify-between border rounded-xl p-5 cursor-pointer hover:border-[#b59a7c]">
                                    <div class="flex items-center gap-4">
                                        <input type="radio" name="metode" value="Transfer BCA" checked>
                                        <i class="fa-solid fa-building-columns text-2xl text-[#b59a7c] w-8 text-center"></i>
                                        <span>Transfer BCA</span>
                                    </div>
                                </label>

                                <label class="flex items-center justify-between border rounded-xl p-5 cursor-pointer hover:border-[#b59a7c]">
                                    <div class="flex items-center gap-4">
                                        <input type="radio" name="metode" value="Transfer BNI">
                                        <i class="fa-solid fa-building-columns text-2xl text-[#b59a7c] w-8 text-center"></i>
                                        <span>Transfer BNI</span>
                                    </div>
                                </label>

                                <label class="flex items-center justify-between border rounded-xl p-5 cursor-pointer hover:border-[#b59a7c]">
                                    <div class="flex items-center gap-4">
                                        <input type="radio" name="metode" value="Transfer Mandiri">
                                        <i class="fa-solid fa-building-columns text-2xl text-[#b59a7c] w-8 text-center"></i>
                                        <span>Transfer Mandiri</span>
                                    </div>
                                </label>

                                <label class="flex items-center justify-between border rounded-xl p-5 cursor-pointer hover:border-[#b59a7c]">
                                    <div class="flex items-center gap-4">
                                        <input type="radio" name="metode" value="QRIS">
                                        <i class="fa-solid fa-qrcode text-2xl text-[#b59a7c] w-8 text-center"></i>
                                        <span>QRIS</span>
                                    </div>
                                </label>

                                <label class="flex items-center justify-between border rounded-xl p-5 cursor-pointer hover:border-[#b59a7c]">
                                    <div class="flex items-center gap-4">
                                        <input type="radio" name="metode" value="GoPay">
                                        <i class="fa-solid fa-wallet text-2xl text-[#b59a7c] w-8 text-center"></i>
                                        <span>GoPay</span>
                                    </div>
                                </label>
                            </div>

                            <div class="mt-10">
                                <label class="block text-lg font-semibold mb-4">
                                    Upload Bukti Pembayaran
                                </label>
                                <div class="border-2 border-dashed border-[#b59a7c] rounded-2xl p-8 text-center bg-[#faf7f2]">
                                    <i class="fa-solid fa-cloud-arrow-up text-5xl text-[#b59a7c] mb-4"></i>
                                    <p class="text-gray-600 mb-4">
                                        Upload screenshot atau foto bukti transfer
                                    </p>
                                    <input type="file" name="bukti" required class="block w-full text-sm">
                                </div>
                            </div>

                            <button type="submit" class="mt-8 w-full bg-gradient-to-r from-[#b59a7c] to-[#9d8264] hover:from-[#a78b6d] hover:to-[#8c7154] text-white py-4 rounded-2xl text-lg font-semibold shadow-lg transition">
                                <i class="fa-solid fa-lock mr-2"></i>
                                Bayar Sekarang
                            </button>
                        @elseif($pemesanan->status_pemesanan == 'Menunggu Verifikasi')
                            <div class="text-center py-12">
                                <div class="w-20 h-20 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-6">
                                    <i class="fa-solid fa-clock text-4xl text-blue-500 animate-pulse"></i>
                                </div>
                                <h4 class="text-2xl font-bold text-gray-800 mb-2">Pembayaran Sedang Diverifikasi</h4>
                                <p class="text-gray-500 max-w-md mx-auto mb-6">Kami sedang memeriksa bukti transfer Anda. Verifikasi biasanya memerlukan waktu beberapa menit hingga 1 jam.</p>
                                <a href="{{ route('pembayaran.index') }}" class="inline-block bg-gradient-to-r from-[#b59a7c] to-[#9d8264] text-white px-6 py-3 rounded-xl font-semibold shadow hover:brightness-110 transition">
                                    Lihat Riwayat Pembayaran
                                </a>
                            </div>
                        @elseif($pemesanan->status_pemesanan == 'Dikonfirmasi' || $pemesanan->status_pemesanan == 'Selesai')
                            <div class="text-center py-12">
                                <div class="w-20 h-20 bg-green-50 rounded-full flex items-center justify-center mx-auto mb-6">
                                    <i class="fa-solid fa-circle-check text-4xl text-green-500"></i>
                                </div>
                                <h4 class="text-2xl font-bold text-gray-800 mb-2">Pembayaran Berhasil!</h4>
                                <p class="text-gray-500 max-w-md mx-auto mb-6">Terima kasih! Pembayaran Anda telah kami terima dan jadwal sesi foto Anda telah dikonfirmasi.</p>
                                <a href="{{ route('pembayaran.index') }}" class="inline-block bg-gradient-to-r from-[#b59a7c] to-[#9d8264] text-white px-6 py-3 rounded-xl font-semibold shadow hover:brightness-110 transition">
                                    Lihat Riwayat Pembayaran
                                </a>
                            </div>
                        @else
                            <div class="text-center py-12">
                                <div class="w-20 h-20 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-6">
                                    <i class="fa-solid fa-circle-xmark text-4xl text-red-500"></i>
                                </div>
                                <h4 class="text-2xl font-bold text-gray-800 mb-2">Pemesanan Dibatalkan</h4>
                                <p class="text-gray-500 max-w-md mx-auto mb-6">Status booking Anda saat ini adalah Dibatalkan. Jika ada pertanyaan, silakan hubungi admin kami.</p>
                            </div>
                        @endif

                    </div>

                </div>

                {{-- RIGHT --}}
                <div>

                    <div class="bg-white rounded-3xl shadow-lg p-8 sticky top-28">

                        <h3 class="text-2xl font-bold mb-8">

                            Ringkasan Pembayaran

                        </h3>

                        <div class="space-y-4">

                            <div class="flex justify-between">

                                <span>ID Booking</span>

                                <b>{{ $pemesanan->id_pemesanan }}</b>

                            </div>

                            <div class="flex justify-between">

                                <span>Paket</span>

                                <b>{{ $pemesanan->paketFoto->nama_paket }}</b>

                            </div>

                            <div class="flex justify-between">

                                <span>Fotografer</span>

                                <b>{{ $pemesanan->fotografer->nama_fotografer }}</b>

                            </div>

                            <div class="flex justify-between">

                                <span>Tanggal</span>

                                <b>{{ $pemesanan->tanggal_booking }}</b>

                            </div>

                            <div class="flex justify-between">

                                <span>Jam</span>

                                <b>{{ $pemesanan->jam_booking }}</b>

                            </div>

                        </div>

                        <hr class="my-8">

                        <div class="flex justify-between">

                            <span>Subtotal</span>

                            <span>

                                Rp {{ number_format($pemesanan->total_biaya,0,',','.') }}

                            </span>

                        </div>

                        <div class="flex justify-between mt-3">

                            <span>Biaya Admin</span>

                            <span>Rp 0</span>

                        </div>

                        <hr class="my-8">

                        <div class="flex justify-between text-2xl font-bold text-[#b59a7c]">

                            <span>Total</span>

                            <span>

                                Rp {{ number_format($pemesanan->total_biaya,0,',','.') }}

                            </span>

                        </div>

                        <div class="mt-8">

                            @if($pemesanan->status_pemesanan=="Pending")

                                <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full">

                                    Menunggu Pembayaran

                                </span>

                            @elseif($pemesanan->status_pemesanan=="Menunggu Verifikasi")

                                <span class="bg-blue-100 text-blue-700 px-4 py-2 rounded-full">

                                    Menunggu Verifikasi

                                </span>

                            @elseif($pemesanan->status_pemesanan=="Selesai")

                                <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full">

                                    Pembayaran Berhasil

                                </span>

                            @endif

                        </div>

                    </div>

                </div>

            </div>

        </form>

    </div>

</div>

@endsection