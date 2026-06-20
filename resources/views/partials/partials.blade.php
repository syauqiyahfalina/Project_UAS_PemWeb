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
        <div class="bg-cream-100 rounded-3xl p-8 border border-cream-200 hover:shadow-lg transition">

            <h4 class="text-xl font-bold text-cream-800">
                {{ $paket->nama_paket }}
            </h4>

            <p class="text-cream-600 mt-3">
                {{ $paket->deskripsi }}
            </p>

            <div class="mt-5 text-cream-600 text-2xl font-black">
                Rp {{ number_format($paket->harga,0,',','.') }}
            </div>

        </div>
        @empty
        <p class="text-cream-600">
            Belum ada paket.
        </p>
        @endforelse

    </div>

</section>