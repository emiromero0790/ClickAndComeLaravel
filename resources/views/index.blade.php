<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>MesaGo - Reservas</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="font-sans antialiased bg-gray-100">
    <div class="min-h-screen">

        <nav x-data="{ open: false }" class="bg-white border-b border-gray-100 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-20">

                    <div class="flex items-center space-x-4">
                        <div class="text-lg font-medium text-red-600">
                            Morelia, México
                        </div>
                        <livewire:search-restaurantes />
                    </div>

                    <div class="flex items-center space-x-6">

                        <a href="#" class="text-lg text-gray-500 hover:text-gray-700 hidden lg:block">
                            Para restaurantes
                        </a>

                        <div class="flex items-center space-x-2">
                            <svg class="w-5 h-5 text-red-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0118 15v3h-2zM4.75 12.094A5.973 5.973 0 004 15v3H2v-3a3.005 3.005 0 012.25-2.906z" />
                            </svg>
                            <span class="text-lg font-bold text-red-600">2</span>

                            <span class="text-gray-300" aria-hidden="true">|</span>

                            <span class="text-lg font-bold text-red-600">hoy</span>

                            <span class="text-gray-300" aria-hidden="true">|</span>

                            <span class="text-lg text-gray-500">Todo el dia</span>
                        </div>

                        <div x-data="{ dropdownOpen: false }" class="relative">

                            <button @click="dropdownOpen = !dropdownOpen" class="flex items-center justify-center w-10 h-10 text-gray-500 rounded-full hover:bg-gray-100 focus:outline-none">
                                <svg class="w-7 h-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </button>

                            <div x-show="dropdownOpen"
                                @click.away="dropdownOpen = false"
                                x-transition
                                class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50"
                                style="display: none;">

                                @guest
                                    <a href="{{ route('login') }}" class="block px-4 py-2 text-lg text-gray-700 hover:bg-gray-100">
                                        Entrar
                                    </a>
                                    <a href="{{ route('register') }}" class="block px-4 py-2 text-lg text-gray-700 hover:bg-gray-100">
                                        Registrarse
                                    </a>
                                @endguest

                                @auth
                                    <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-lg text-gray-700 hover:bg-gray-100">
                                        Mi Perfil
                                    </a>

                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <a href="{{ route('logout') }}"
                                        class="block w-full text-left px-4 py-2 text-lg text-gray-700 hover:bg-gray-100"
                                        onclick="event.preventDefault(); this.closest('form').submit();">
                                            Cerrar sesión
                                        </a>
                                    </form>
                                @endauth
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </nav>

        <div
            x-data="{
                activeSlide: 1,
                slides: [
                    { id: 1, src: '{{ asset('images/carousel/carousel1.jpg') }}' },
                    { id: 2, src: '{{ asset('images/carousel/carousel2.jpg') }}' },
                    { id: 3, src: '{{ asset('images/carousel/carousel3.jpg') }}' }
                ],
                loop() {
                    setInterval(() => {
                        this.activeSlide = this.activeSlide === 3 ? 1 : this.activeSlide + 1
                    }, 3000)
                }
            }"
            x-init="loop()"
            class="relative w-full h-[700px] overflow-hidden"
        >
            <template x-for="slide in slides" :key="slide.id">
                <div
                    x-show="activeSlide === slide.id"
                    x-transition:enter="transition ease-out duration-1000"
                    x-transition:enter-start="opacity-0 transform scale-105"
                    x-transition:enter-end="opacity-100 transform scale-100"
                    x-transition:leave="transition ease-in duration-1000"
                    x-transition:leave-start="opacity-100 transform scale-100"
                    x-transition:leave-end="opacity-0 transform scale-95"
                    class="absolute inset-0"
                    style="display: none;"
                >
                    <img :src="slide.src" alt="Carousel Image" class="w-full h-full object-cover">
                </div>
            </template>

            <div class="absolute bottom-8 left-8 bg-white p-6 rounded-lg shadow-lg max-w-sm z-10">
                <span class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/10">
                    NUEVO
                </span>
                <h3 class="mt-2 text-xl font-bold text-gray-900">
                    Inauguraciones más atractivas del país
                </h3>
                <p class="mt-1 text-sm text-gray-600">
                    Descubre las nuevas inauguraciones imprescindibles.
                </p>
            </div>
        </div>

        </div>

    <main class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">

        <x-secciones titulo="Recomendado para ti" />
        <x-lista-restaurantes :restaurantes="$restaurantesRecomendados" />

        <x-secciones titulo="Reservar para esta noche" href="#" :icono="true" />
        <x-lista-restaurantes :restaurantes="$restaurantesParaNoche" />

    </main>

    <div class="w-full bg-red-500 mt-12 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-white mb-6">
                Populares esta semana
            </h2>
            <x-lista-restaurantes :restaurantes="$masRestaurantes" color="red" />
        </div>
    </div>

    <x-modal-restaurante />
    <div class="-mt-[70px]">
    <x-footer/>
    </div>

@livewireScripts
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
