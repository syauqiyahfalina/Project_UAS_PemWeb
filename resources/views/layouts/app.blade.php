<!DOCTYPE html>
<html lang="id" class="scroll-smooth h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lumière Studio - Professional Photography</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,500;1,600;1,700&family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'heading': ['"Playfair Display"', 'Georgia', 'serif'],
                        'body': ['Poppins', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        cream: {
                            50: '#FFFDF5',
                            100: '#FFF8E7',
                            200: '#F5ECCE',
                            300: '#E8DCC8',
                            400: '#D4C5A9',
                            500: '#C4B090',
                            600: '#A0896C',
                            700: '#8B7355',
                            800: '#6B5B45',
                            900: '#5C4E3A',
                        }
                    }
                }
            }
        }
    </script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Poppins', system-ui, sans-serif;
        }
        h1, h2, h3, h4, h5, h6,
        .font-heading {
            font-family: 'Playfair Display', Georgia, serif;
        }
    </style>
</head>

<body class="bg-cream-50 text-cream-700 font-body antialiased selection:bg-cream-400 selection:text-white min-h-screen flex flex-col">

    @if(session('success'))
        <div class="fixed top-24 right-5 bg-emerald-500 text-white px-6 py-3 rounded-xl shadow-lg z-50">
            {{ session('success') }}
        </div>
    @endif

    @include('partials.nav')

    <main class="flex-grow bg-cream-50">
        @yield('content')
    </main>

    @include('partials.footer')

    @include('partials.whatsapp')

</body>
</html>