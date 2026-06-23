<nav class="sticky top-0 z-50 backdrop-blur-md bg-gradient-to-r from-[#1e1b18] via-[#2d2822] to-[#1e1b18] p-4 transition-all shadow-sm">
    <div class="container mx-auto flex justify-between items-center px-4">
        <div class="flex items-center space-x-2">
            <div class="flex items-center gap-3">
                <i class="fa-solid fa-camera-retro text-2xl text-cream-400 animate-pulse"></i>
                
                <span class="font-serif tracking-widest text-xl uppercase font-bold text-cream-200">
                    Lumière <span class="text-[#b59a7c] font-light">Studio</span>
                </span>
            </div>
        </div>

        <div class="hidden md:flex items-center space-x-8 font-medium text-sm tracking-wide">

    <a href="{{ route('home') }}" class="text-cream-300 hover:text-white transition-colors duration-300">
        Beranda
    </a>

    <a href="{{ route('tentang') }}" class="text-cream-300 hover:text-white transition-colors duration-300">
        Tentang Aplikasi
    </a>

    <a href="{{ route('paket') }}" class="text-cream-300 hover:text-white transition-colors duration-300">
        Paket Foto
    </a>

    <a href="{{ route('fotografer') }}" class="text-cream-300 hover:text-white transition-colors duration-300">
        Fotografer
    </a>

            @if(Auth::check())
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                       class="bg-transparent border border-cream-400 hover:border-white px-5 py-2 rounded-full transition-all duration-300 shadow-md text-cream-200 hover:text-white">
                        <i class="fa-solid fa-sign-out-alt text-cream-400 mr-2"></i>
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('register') }}"
                   class="bg-transparent border border-cream-400 hover:border-white px-5 py-2 rounded-full transition-all duration-300 shadow-md text-cream-200 hover:text-white">
                    <i class="fa-solid fa-user-plus text-cream-400 mr-2"></i>
                    Daftar
                </a>
                <a href="{{ route('login') }}"
                   class="bg-gradient-to-r from-cream-500 to-cream-600 text-white px-5 py-2 rounded-full transition-all duration-300 shadow-md hover:brightness-110">
                    <i class="fa-solid fa-sign-in-alt mr-2"></i>
                    Login
                </a>
            @endif
        </div>
    </div>
</nav>