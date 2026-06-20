<header id="hero-section" class="relative min-h-[85vh] flex items-center justify-center text-center text-white overflow-hidden">
    
    <div id="bg-1" class="absolute inset-0 bg-cover bg-center bg-no-repeat transition-opacity duration-1000 ease-in-out opacity-100 z-0"></div>

    <div id="bg-2" class="absolute inset-0 bg-cover bg-center bg-no-repeat transition-opacity duration-1000 ease-in-out opacity-0 z-0"></div>

    <div class="absolute inset-0 bg-black/40 radial z-10"></div>

    <div class="relative container mx-auto px-4 z-20">
        <span class="inline-block bg-cream text-dark text-xs uppercase tracking-wider mb-4 px-3 py-1.5 rounded-full">
            Capture the Perfect Frame
        </span>

        <h2 class="text-4xl md:text-6xl font-bold mb-4 leading-tight">
            Abadikan Setiap Momen<br>
            <span class="bg-gradient-to-r from-cream to-white bg-clip-text text-transparent">
                Berhargamu secara Nyata
            </span>
        </h2>

        <p class="text-cream-300 text-base md:text-lg max-w-2xl mx-auto mb-8">
            Layanan studio foto profesional dengan perangkat premium dan fotografer andalan.
        </p>

        <a href="/booking" class="inline-block bg-[#b59a7c] text-white hover:bg-[#a3896b] font-medium px-8 py-3.5 rounded-full transition duration-300">
            Booking Jadwal Sekarang
        </a>
    </div>
</header>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Jalur foto Anda di folder public/images/
        const images = [
            "{{ asset('images/photo1.jpeg') }}",
            "{{ asset('images/photo2.jpeg') }}",
            "{{ asset('images/photo3.jpeg') }}"
        ];

        let currentIndex = 0;
        const bg1 = document.getElementById("bg-1");
        const bg2 = document.getElementById("bg-2");
        
        // Set gambar awal pada lapisan pertama
        if (images.length > 0) {
            bg1.style.backgroundImage = `url('${images[currentIndex]}')`;
        }

        // Penanda lapisan mana yang sedang aktif di depan
        let isBg1Active = true;

        function crossFadeBackground() {
            // Hitung index gambar berikutnya
            currentIndex = (currentIndex + 1) % images.length;
            const nextImageUrl = `url('${images[currentIndex]}')`;

            if (isBg1Active) {
                // Masukkan gambar baru ke lapisan belakang (bg-2), lalu pudarkan muncul
                bg2.style.backgroundImage = nextImageUrl;
                bg2.classList.remove('opacity-0');
                bg2.classList.add('opacity-100');
                
                // Pudarkan hilang lapisan depan (bg-1)
                bg1.classList.remove('opacity-100');
                bg1.classList.add('opacity-0');
            } else {
                // Kebalikannya: Masukkan gambar baru ke bg-1, lalu pudarkan muncul
                bg1.style.backgroundImage = nextImageUrl;
                bg1.classList.remove('opacity-0');
                bg1.classList.add('opacity-100');
                
                // Pudarkan hilang lapisan belakang (bg-2)
                bg2.classList.remove('opacity-100');
                bg2.classList.add('opacity-0');
            }

            // Balik status aktif untuk transisi putaran berikutnya
            isBg1Active = !isBg1Active;
        }

        // Jalankan efek cross-fade setiap 4 detik (4000ms)
        if (images.length > 1) {
            setInterval(crossFadeBackground, 4000);
        }
    });
</script>