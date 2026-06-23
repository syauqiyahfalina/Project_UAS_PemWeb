<section id="fotografer" class="container mx-auto py-24 px-6 border-t border-cream-300">

    <div class="text-center mb-16">
        <h3 class="text-4xl font-black text-cream-800">
            Tim Fotografer ── .✦
        </h3>

        <p class="text-cream-600 mt-3">
            Tim profesional Lumière Studio yang siap mengabadikan momen terbaik Anda.
        </p>
    </div>

    <div class="grid md:grid-cols-4 gap-8">

        @forelse($daftarfotografer as $ft)

        <div class="bg-white rounded-3xl overflow-hidden border border-cream-200 shadow-lg hover:shadow-2xl transition duration-300">

            {{-- FOTO --}}
            @if($ft->foto)

                <img src="{{ asset('storage/' . $ft->foto) }}"
                     alt="{{ $ft->nama_fotografer }}"
                     class="w-full h-72 object-cover">

            @else

                <div class="w-full h-72 bg-gradient-to-br from-cream-300 to-cream-500 flex items-center justify-center">

                    <span class="text-6xl font-bold text-white">
                        {{ strtoupper(substr($ft->nama_fotografer, 0, 1)) }}
                    </span>

                </div>

            @endif

            <div class="p-6 text-center">

                <h4 class="text-xl font-bold text-cream-800">
                    {{ $ft->nama_fotografer }}
                </h4>

                <p class="text-cream-600 mt-2">
                    {{ $ft->spesialisasi }}
                </p>

                <div class="mt-5">

                    @if($ft->status_ketersediaan == 'Tersedia')

                        <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">
                            ● Tersedia
                        </span>

                    @else

                        <span class="bg-red-100 text-red-700 px-4 py-2 rounded-full text-sm font-semibold">
                            ● Tidak Tersedia
                        </span>

                    @endif

                </div>

            </div>

        </div>

        @empty

        <div class="col-span-4 text-center text-cream-600">
            Belum ada fotografer.
        </div>

        @endforelse

    </div>

</section>