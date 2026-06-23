<section id="paket" class="container mx-auto py-24 px-6 border-t border-cream-300">

    <div class="text-center mb-16">
        <h3 class="text-4xl font-black text-cream-800">
            Pilihan Paket Foto ── .✦
        </h3>

        <p class="text-cream-600 mt-3">
            Pilih paket sesuai kebutuhan Anda
        </p>
    </div>

    <div class="grid md:grid-cols-3 gap-8">

        @forelse($daftarpaket as $paket)

        <div class="bg-white rounded-3xl overflow-hidden border border-cream-200 shadow-lg hover:shadow-2xl transition duration-300 group">

            @if($paket->foto)

                <img
                    src="{{ Storage::url($paket->foto) }}"
                    alt="{{ $paket->nama_paket }}"
                    class="w-full h-64 object-cover group-hover:scale-105 transition duration-500">

            @else

                <div class="w-full h-64 bg-cream-200 flex items-center justify-center">
                    <i class="fa-solid fa-camera text-5xl text-cream-500"></i>
                </div>

            @endif

            <div class="p-6">

                <h4 class="text-2xl font-bold text-cream-800">
                    {{ $paket->nama_paket }}
                </h4>

                <p class="text-cream-600 mt-3">
                    {{ $paket->deskripsi }}
                </p>

                <div class="flex justify-between items-center mt-5">

                    <span class="text-2xl font-black text-[#b59a7c]">
                        Rp {{ number_format($paket->harga,0,',','.') }}
                    </span>

                    <span class="bg-cream-100 px-3 py-2 rounded-full text-sm font-semibold">
                        {{ $paket->durasi_menit }} Menit
                    </span>

                </div>

                <a href="{{ route('booking.create') }}"
                    class="block text-center mt-6 bg-[#b59a7c] hover:bg-[#9d8264] text-white py-3 rounded-xl font-semibold transition">

                    Booking Sekarang

                </a>

            </div>

        </div>

        @empty

            <div class="col-span-3 text-center text-cream-600">
                Belum ada paket foto.
            </div>

        @endforelse

    </div>

</section>