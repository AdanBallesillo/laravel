<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />

    <title>@yield('titulo', 'The Office Fan Page')</title>

    <!-- Estilos -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
</head>

<body class="font-sans bg-gray-50">

    {{-- HEADER --}}
    <header class="bg-blue-700 text-white p-4 shadow">
        <div class="max-w-6xl mx-auto flex items-center justify-between">
            <a href="{{ route('inicio') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo.jpg') }}" alt="Logo" class="w-28" />
            </a>
            <nav class="space-x-6 hidden md:block">
                <a href="{{ route('inicio') }}" class="hover:underline">Inicio</a>
                <a href="{{ route('personajes') }}" class="hover:underline">Personajes</a>
                <a href="{{ route('contacto') }}" class="hover:underline">Contacto</a>
            </nav>
        </div>
    </header>

    {{-- CONTENIDO DE CADA VISTA --}}
    <main class="min-h-screen py-8">
        @yield('contenido')
    </main>

    {{-- FOOTER --}}
    <footer class="max-w-6xl mx-auto mt-10 text-center text-gray-500 py-6">
        © 2025 The Office Fan Page — Proyecto hecho por Adán Ballesillo
    </footer>

</body>
</html>
