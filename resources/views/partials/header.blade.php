<nav class="sticky top-0 z-50 backdrop-blur-md bg-slate-900/70 border-b border-slate-800/50 p-4 transition-all">
    <div class="container mx-auto flex justify-between items-center px-4">
        <div class="flex items-center space-x-2">
            <i class="fa-solid fa-camera-retro text-2xl text-orange-500 animate-pulse"></i>
            <h1 class="text-xl font-black tracking-widest bg-gradient-to-r from-orange-500 to-amber-400 bg-clip-text text-transparent">
                Lumiere Studio
            </h1>
        </div>

    <div class="hidden md:flex items-center space-x-8 font-medium text-sm tracking-wide">
        <a href="{{ route('home') }}" class="hover:text-orange-400 transition-colors duration-300">
            Beranda
        </a>
        <a href="{{ route('paket') }}" class="hover:text-orange-400 transition-colors duration-300">
            Paket Foto
        </a>

        <a href="{{ route('fotografer') }}" class="hover:text-orange-400 transition-colors duration-300">
            Fotografer
        </a>

        @if(Auth::check())
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit"
                   class="bg-slate-800 border border-slate-700 hover:border-orange-500/50 px-5 py-2 rounded-full transition-all duration-300 shadow-md">
                    <i class="fa-solid fa-sign-out-alt text-orange-400 mr-2"></i>
                    Logout
                </button>
            </form>
        @else
            <a href="{{ route('register') }}"
               class="bg-slate-800 border border-slate-700 hover:border-orange-500/50 px-5 py-2 rounded-full transition-all duration-300 shadow-md">
                <i class="fa-solid fa-user-plus text-orange-400 mr-2"></i>
                Daftar
            </a>
            <a href="{{ route('login') }}"
               class="bg-gradient-to-r from-orange-500 to-amber-500 text-white px-5 py-2 rounded-full transition-all duration-300 shadow-md">
                <i class="fa-solid fa-sign-in-alt mr-2"></i>
                Login
            </a>
        @endif
    </div>
</div>

</nav>

<header class="relative min-h-[85vh] flex items-center justify-center overflow-hidden bg-cover bg-center"
    style="background-image: linear-gradient(to bottom, rgba(15, 23, 42, 0.8), rgba(15, 23, 42, 0.95)), url('https://images.unsplash.com/photo-1542038784456-1ea8e935640e?auto=format&fit=crop&q=80&w=1920');">

<div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(249,115,22,0.15)_0%,transparent_60%)]"></div>

<div class="relative container mx-auto text-center px-6 z-10 py-12">
    <span class="inline-block bg-orange-500/10 text-orange-400 border border-orange-500/30 text-xs px-4 py-1.5 rounded-full font-bold uppercase tracking-widest mb-6">
        Capture the Perfect Frame
    </span>

    <h2 class="text-4xl md:text-6xl lg:text-7xl font-black mb-6 tracking-tight leading-none text-[#D4AF37]">
    Abadikan Setiap Momen<br>
        <span class="bg-gradient-to-r from-orange-500 via-amber-400 to-yellow-300 bg-clip-text text-transparent">
            Berhargamu secara Nyata
        </span>
    </h2>

    <p class="text-slate-400 text-base md:text-xl mb-10 max-w-2xl mx-auto font-light leading-relaxed">
        Layanan studio foto profesional dengan perangkat premium dan fotografer andalan.
    </p>

    <a href="{{ route('booking.create') }}"
       class="bg-gradient-to-r from-orange-500 to-amber-500 text-white font-bold px-8 py-4 rounded-full">
        Booking Jadwal Sekarang
    </a>
</div>

</header>
