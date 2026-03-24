<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cozy</title>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite('resources/css/app.css')

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>

<body class="bg-orange-50">

    <header class="bg-white shadow-lg">
        <nav class="max-w-7xl mx-auto flex items-center justify-between px-8 py-5">

            <!-- LOGO MIS EN EVIDENCE -->
            <div class="flex items-center gap-3 bg-orange-100 px-4 py-2 rounded-xl shadow-sm">
                <img src="/images/logo.png" alt="Cozy Logo" class="h-14">
            </div>

            <!-- MENU -->
            <ul class="flex items-center gap-10 font-medium text-lg">

                <li>
                    <a href="{{ route('posts.index') }}" class="text-gray-700 hover:text-orange-500 transition">
                        Accueil
                    </a>
                </li>
                @guest
                    <li>
                        <a href="/login" class="text-gray-700 hover:text-orange-500 transition">
                            Se connecter
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('register') }}"
                            class="bg-orange-500 text-white px-6 py-2 rounded-lg hover:bg-orange-600 transition shadow">
                            S'inscrire
                        </a>
                    </li>
                @endguest


                @auth
                    <div class="relative" x-data="{ open: false }">

                        <button @click="open = !open"
                            class="w-10 h-10 rounded-full overflow-hidden border-2 border-orange-400 flex items-center justify-center bg-gray-100">

                            @if(Auth::user()->avatar)
                                <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="Avatar" class="w-full h-full object-cover">
                            @else
                                <img src="/images/menu.jpg" alt="User" class="w-full h-full object-cover">
                            @endif
                        </button>

                        <!-- Dropdown -->
                        <div x-show="open" @click.outside="open = false" x-transition
                            class="absolute right-0 mt-3 w-48 bg-white rounded-lg shadow-lg py-2">

                            <p class="px-4 py-2 font-semibold text-gray-700">
                                {{ Auth::user()->username }}
                            </p>

                            <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-gray-600 hover:bg-orange-100">
                                profil
                            </a>

                            <form method="post" action="{{ route('logout') }}">
                                @csrf
                                <button class="w-full text-left px-4 py-2 text-red-500 hover:bg-red-50">
                                    Logout
                                </button>
                            </form>

                        </div>

                    </div>
                @endauth
            </ul>

        </nav>



        </nav>
    </header>

    <main class="max-w-6xl mx-auto mt-16 px-6">

        {{ $slot }}
    </main>

</body>

</html>
