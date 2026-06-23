@extends('layouts.app')

@section('content')

<!-- Hero -->
<section class="bg-gradient-to-r from-black via-gray-900 to-black py-24">

    <div class="container mx-auto px-6 text-center">

        <h1 class="text-5xl font-black text-yellow-400 mb-6">
            Tentang Lumière Studio
        </h1>

        <p class="text-gray-300 text-lg max-w-3xl mx-auto leading-8">
            Lumière Studio merupakan Sistem Informasi Reservasi Studio Foto
            berbasis web yang dirancang untuk memberikan kemudahan kepada
            pelanggan dalam melakukan reservasi sesi foto secara online
            dengan cepat, mudah, dan profesional.
        </p>

    </div>

</section>


<!-- Tentang -->
<section class="py-20 bg-white">

    <div class="container mx-auto px-6">

        <div class="grid md:grid-cols-2 gap-16">

            <div>

                <h2 class="text-3xl font-bold text-yellow-700 mb-6">
                    Latar Belakang
                </h2>

                <p class="text-gray-700 leading-8">
                    Perkembangan teknologi informasi mendorong transformasi
                    digital dalam berbagai bidang, termasuk industri fotografi.
                    Proses reservasi yang masih dilakukan secara manual sering
                    menyebabkan keterlambatan informasi, kesalahan pencatatan,
                    serta kurang efektif dalam pengelolaan jadwal pemotretan.

                    Oleh karena itu, Lumière Studio dikembangkan sebagai solusi
                    digital untuk mempermudah pelanggan melakukan reservasi
                    studio foto kapan saja dan di mana saja.
                </p>

            </div>

            <div>

                <h2 class="text-3xl font-bold text-yellow-700 mb-6">
                    Tujuan Aplikasi
                </h2>

                <ul class="space-y-4 text-gray-700">

                    <li>✔ Mempermudah reservasi studio foto secara online.</li>

                    <li>✔ Menyediakan informasi paket foto secara lengkap.</li>

                    <li>✔ Mengelola jadwal fotografer secara efisien.</li>

                    <li>✔ Mempermudah proses pembayaran.</li>

                    <li>✔ Mengelola data reservasi secara terintegrasi.</li>

                </ul>

            </div>

        </div>

    </div>

</section>


<!-- Fitur -->
<section class="py-20 bg-gray-100">

    <div class="container mx-auto px-6">

        <h2 class="text-4xl font-bold text-center text-yellow-700 mb-14">
            Fitur Utama
        </h2>

        <div class="grid md:grid-cols-3 gap-8">

            <div class="bg-white rounded-2xl shadow-lg p-8 text-center">

                <div class="text-5xl mb-4">📅</div>

                <h3 class="font-bold text-xl mb-3">
                    Reservasi Online
                </h3>

                <p>
                    Booking studio foto secara online tanpa harus datang langsung.
                </p>

            </div>

            <div class="bg-white rounded-2xl shadow-lg p-8 text-center">

                <div class="text-5xl mb-4">📸</div>

                <h3 class="font-bold text-xl mb-3">
                    Paket Foto
                </h3>

                <p>
                    Berbagai pilihan paket sesuai kebutuhan pelanggan.
                </p>

            </div>

            <div class="bg-white rounded-2xl shadow-lg p-8 text-center">

                <div class="text-5xl mb-4">👨‍💼</div>

                <h3 class="font-bold text-xl mb-3">
                    Pilih Fotografer
                </h3>

                <p>
                    Pelanggan dapat melihat fotografer yang tersedia.
                </p>

            </div>

            <div class="bg-white rounded-2xl shadow-lg p-8 text-center">

                <div class="text-5xl mb-4">💳</div>

                <h3 class="font-bold text-xl mb-3">
                    Pembayaran
                </h3>

                <p>
                    Upload bukti pembayaran dengan mudah.
                </p>

            </div>

            <div class="bg-white rounded-2xl shadow-lg p-8 text-center">

                <div class="text-5xl mb-4">🖼</div>

                <h3 class="font-bold text-xl mb-3">
                    Galeri
                </h3>

                <p>
                    Menampilkan hasil foto terbaik dari Lumière Studio.
                </p>

            </div>

            <div class="bg-white rounded-2xl shadow-lg p-8 text-center">

                <div class="text-5xl mb-4">⚙</div>

                <h3 class="font-bold text-xl mb-3">
                    Dashboard Admin
                </h3>

                <p>
                    Mengelola reservasi, paket, fotografer, dan pembayaran.
                </p>

            </div>

        </div>

    </div>

</section>


<!-- Teknologi -->
<section class="py-20 bg-white">

    <div class="container mx-auto px-6 text-center">

        <h2 class="text-4xl font-bold text-yellow-700 mb-10">
            Teknologi yang Digunakan
        </h2>

        <div class="flex flex-wrap justify-center gap-5">

            <span class="px-6 py-3 bg-yellow-500 text-white rounded-full">
                Laravel 12
            </span>

            <span class="px-6 py-3 bg-yellow-500 text-white rounded-full">
                Filament
            </span>

            <span class="px-6 py-3 bg-yellow-500 text-white rounded-full">
                Tailwind CSS
            </span>

            <span class="px-6 py-3 bg-yellow-500 text-white rounded-full">
                MySQL
            </span>

            <span class="px-6 py-3 bg-yellow-500 text-white rounded-full">
                Spatie Permission
            </span>

        </div>

    </div>

</section>

@endsection