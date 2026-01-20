<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'RA6 - Laravel Seeders')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-4">
                    <h1 class="text-2xl font-bold">📊 RA6 - Datos de Prueba</h1>
                </div>
                <div class="flex space-x-4">
                    <a href="{{ route('users.index') }}" class="hover:bg-blue-700 px-4 py-2 rounded {{ request()->routeIs('users.*') ? 'bg-blue-700' : '' }}">
                        👥 Usuarios
                    </a>
                    <a href="{{ route('posts.index') }}" class="hover:bg-blue-700 px-4 py-2 rounded {{ request()->routeIs('posts.*') ? 'bg-blue-700' : '' }}">
                        📝 Publicaciones
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Contenido -->
    <main class="container mx-auto px-4 py-8">
        @yield('content')
    </main>
</body>
</html>

