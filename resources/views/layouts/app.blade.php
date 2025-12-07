<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @stack('styles')

    <title>
        DevStagram - @yield('titulo') - {{ config('app.name', 'Laravel') }}
    </title>

    {{-- Cargar Tailwind + Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles()
</head>

<body class="bg-gray-100 text-gray-900">

  <header class="p-5 bg-white shadow">
    <div class="container mx-auto flex justify-between items-center">

        <!-- Logo -->
        <a href="{{ route('home')}}" class="text-3xl font-black">Joinova</a>

        <!-- Navegación -->
        <nav class="flex gap-4 items-center">

            @auth

                <a href="{{ route('posts.create') }}"
                   class="flex items-center gap-2 bg-gray-300 border p-2 text-gray-600 rounded text-sm font-bold cursor-pointer">

                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" 
                         viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                         class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M6.827 6.175A2.31 2.31 0 0 1..."
                        />
                    </svg>

                    Crear
                </a>

                <a href="{{ route('posts.index', auth()->user()->username) }}"
                   class="font-bold text-gray-600 text-sm hover:text-black">
                    Hola: <span class="font-normal">{{ auth()->user()->username }}</span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="font-bold uppercase text-gray-600 text-sm hover:text-black">
                        Cerrar Sesión
                    </button>
                </form>

            @endauth

            @guest

                <a class="font-bold uppercase text-gray-600 text-sm hover:text-black"
                   href="{{ route('login') }}">
                    Login
                </a>

                <a class="font-bold uppercase text-gray-600 text-sm hover:text-black"
                   href="{{ route('register') }}">
                    Crear Cuenta
                </a>

            @endguest

        </nav>
    </div>
</header>


   <main class="container mx-auto mt-10">
       <h2 class="font-black text-center text-3xl mb-10">
           @yield('titulo')
       </h2>

       @yield('contenido')
   </main>

   <footer class="mt-10 py-5 text-center text-gray-600 text-sm">
       <p>© {{ date('Y') }} JoinovaGroup — Todos los derechos reservados.</p>
   </footer>

@livewireScripts()
</body>
</html>
