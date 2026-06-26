<section id="booking" class="container mx-auto py-24 px-6 border-t border-cream-300">



    <div class="max-w-3xl mx-auto">



        <div class="text-center mb-12">

            <h3 class="text-3xl md:text-4xl font-black mb-3 text-cream-800">

                Booking Sesi Foto

            </h3>



            <div class="w-16 h-1 bg-cream-400 mx-auto rounded-full mb-4"></div>

 

            <p class="text-cream-600">

                Isi data berikut untuk melakukan reservasi jadwal foto Anda.

            </p>

        </div>





        <form action="{{ route('booking.store') }}" method="POST"

              class="bg-cream-100 border border-cream-200 rounded-3xl p-8 space-y-6 shadow-xl">



            @csrf





            <div>

                <label class="block text-sm font-semibold mb-2 text-cream-800">

                    Nama Lengkap

                </label>



                <input type="text"

                       name="nama_pelanggan"

                       placeholder="Masukkan nama Anda"

                       value="{{ auth()->user()->pelanggan?->nama_pelanggan ?? auth()->user()->name }}"

                       required

                       class="w-full bg-white border border-cream-300 rounded-xl px-4 py-3 text-cream-700 placeholder-cream-400 focus:ring-2 focus:ring-cream-400 outline-none">

            </div>





            <div>

                <label class="block text-sm font-semibold mb-2 text-cream-800">

                    Nomor WhatsApp

                </label>



                <input type="text"

                       name="no_hp"

                       placeholder="08xxxxxxxxxx"

                       value="{{ auth()->user()->pelanggan?->nomor_telepon ?? '' }}"

                       required

                       class="w-full bg-white border border-cream-300 rounded-xl px-4 py-3 text-cream-700 placeholder-cream-400 focus:ring-2 focus:ring-cream-400 outline-none">

            </div>





            <div>

                <label class="block text-sm font-semibold mb-2 text-cream-800">

                    Pilih Paket Foto

                </label>



                <select name="paket_id"

                        required

                        class="w-full bg-white border border-cream-300 rounded-xl px-4 py-3 text-cream-700">



                    <option value="">

                        -- Pilih Paket --

                    </option>



                    @foreach($daftarpaket as $paket)



                        <option value="{{ $paket->id }}">

                            {{ $paket->nama_paket }}

                            - Rp {{ number_format($paket->harga,0,',','.') }}

                        </option>



                    @endforeach



                </select>

            </div>







            <div>

                <label class="block text-sm font-semibold mb-2 text-cream-800">

                    Pilih Fotografer

                </label>



                <select name="fotografer_id"

                        required

                        class="w-full bg-white border border-cream-300 rounded-xl px-4 py-3 text-cream-700">



                    <option value="">

                        -- Pilih Fotografer --

                    </option>





                    @foreach($daftarfotografer as $ft)



                        <option value="{{ $ft->id }}">

                            {{ $ft->nama_fotografer }}

                        </option>



                    @endforeach





                </select>

            </div>







            <div class="grid md:grid-cols-2 gap-5">



                <div>

                    <label class="block text-sm font-semibold mb-2 text-cream-800">

                        Tanggal Foto

                    </label>



                    <input type="date"

                           name="tanggal_booking"

                           min="{{ date('Y-m-d') }}"

                           required

                           class="w-full bg-white border border-cream-300 rounded-xl px-4 py-3 text-cream-700">

                </div>





                <div>

                    <label class="block text-sm font-semibold mb-2 text-cream-800">

                        Jam Foto

                    </label>



                    <input type="time"

                           name="jam_booking"

                           required

                           class="w-full bg-white border border-cream-300 rounded-xl px-4 py-3 text-cream-700">

                </div>



            </div>







            <div>

                <label class="block text-sm font-semibold mb-2 text-cream-800">

                    Catatan Tambahan

                </label>



                <textarea name="catatan"

                          rows="4"

                          placeholder="Contoh: foto keluarga, wisuda, pasangan, dll"

                          class="w-full bg-white border border-cream-300 rounded-xl px-4 py-3 text-cream-700 placeholder-cream-400"></textarea>

            </div>







            <button type="submit"

                    class="w-full bg-gradient-to-r from-cream-500 to-cream-600 py-4 rounded-xl font-bold text-white hover:scale-105 transition">



                <i class="fa-solid fa-calendar-check mr-2"></i>

                Kirim Booking



            </button>





        </form>



    </div>



</section>