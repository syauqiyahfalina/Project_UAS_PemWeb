@extends('layouts.app')

@section('content')

<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 bg-gradient-to-br from-cream-50 to-cream-100">
    <div class="max-w-md w-full space-y-8">
        <div class="text-center">
            <i class="fa-solid fa-camera-retro text-5xl text-cream-500 mb-4"></i>
            <h2 class="text-3xl font-black tracking-widest bg-gradient-to-r from-cream-700 to-cream-500 bg-clip-text text-transparent">
                LUMIÈRE STUDIO
            </h2>
            <p class="mt-2 text-cream-600">
                Buat akun baru
            </p>
        </div>

        @if ($errors->any())
            <div class="bg-cream-100 border border-cream-300 text-cream-700 px-4 py-3 rounded-lg text-sm">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form class="mt-8 space-y-6" method="POST" action="{{ route('register.post') }}">
            @csrf

            <div class="rounded-lg shadow-md space-y-4 bg-cream-100 p-6 border border-cream-200">
                <div>
                    <label for="name" class="block text-sm font-medium text-cream-800 mb-2">
                        Nama Lengkap
                    </label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        required
                        value="{{ old('name') }}"
                        class="w-full bg-white border border-cream-300 rounded-lg px-4 py-3 text-cream-700 placeholder-cream-400 focus:outline-none focus:ring-2 focus:ring-cream-400"
                        placeholder="Masukkan nama lengkap">
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-cream-800 mb-2">
                        Email
                    </label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        required
                        value="{{ old('email') }}"
                        class="w-full bg-white border border-cream-300 rounded-lg px-4 py-3 text-cream-700 placeholder-cream-400 focus:outline-none focus:ring-2 focus:ring-cream-400"
                        placeholder="Masukkan email Anda">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-cream-800 mb-2">
                        Password
                    </label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        class="w-full bg-white border border-cream-300 rounded-lg px-4 py-3 text-cream-700 placeholder-cream-400 focus:outline-none focus:ring-2 focus:ring-cream-400"
                        placeholder="Minimal 6 karakter">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-cream-800 mb-2">
                        Konfirmasi Password
                    </label>
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        required
                        class="w-full bg-white border border-cream-300 rounded-lg px-4 py-3 text-cream-700 placeholder-cream-400 focus:outline-none focus:ring-2 focus:ring-cream-400"
                        placeholder="Ulangi password">
                </div>
            </div>

            <button
                type="submit"
                class="w-full bg-gradient-to-r from-cream-500 to-cream-600 text-white font-bold py-3 rounded-lg hover:shadow-lg transition">
                <i class="fa-solid fa-user-plus mr-2"></i>
                Buat Akun
            </button>
        </form>

        <div class="text-center text-sm text-cream-600">
            <p>Sudah punya akun? <a href="{{ route('login') }}" class="text-cream-500 hover:text-cream-600 font-semibold">Login di sini</a></p>
        </div>
    </div>
</div>

@endsection
