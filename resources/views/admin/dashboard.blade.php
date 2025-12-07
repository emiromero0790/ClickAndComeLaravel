<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-3">
            <div class="bg-gradient-to-br from-orange-500 to-red-500 p-2 rounded-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                </svg>
            </div>
            <div>
                <h2 class="font-bold text-2xl text-gray-800">Panel de Administrador</h2>
                <p class="text-sm text-gray-500">Gestiona tu plataforma de restaurantes</p>
            </div>
        </div>
    </x-slot>

    <div class="bg-[#FF462D] py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="text-white mb-4 md:mb-0">
                    <h1 class="text-3xl font-bold">¡Bienvenido, Administrador!</h1>
                    <p class="text-white/80 mt-1">Aquí tienes un resumen de tu plataforma</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('admin.restaurantes.create') }}" class="inline-flex items-center px-5 py-2.5 bg-white text-[#F87171] rounded-full text-sm font-bold hover:bg-gray-100 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Nuevo Restaurante
                    </a>
                    <a href="#" class="inline-flex items-center px-5 py-2.5 bg-white/20 text-white border-2 border-white rounded-full text-sm font-bold hover:bg-white/30 transition-all duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Ver Reportes
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 -mt-16">
                <!-- Total Usuarios -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden transform hover:-translate-y-1 transition-all duration-300 hover:shadow-2xl">
                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-4">
                        <div class="flex items-center justify-between">
                            <div class="bg-white/20 rounded-full p-3">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                            </div>
                            <span class="text-white/80 text-sm font-medium bg-white/20 px-3 py-1 rounded-full">+12%</span>
                        </div>
                    </div>
                    <div class="p-5">
                        <p class="text-4xl font-black text-gray-800">{{ $usuarios->count() }}</p>
                        <p class="text-gray-500 font-medium mt-1">Total Usuarios</p>
                        <div class="mt-3 flex items-center text-sm text-green-600">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span>vs. mes anterior</span>
                        </div>
                    </div>
                </div>

                <!-- Total Restaurantes -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden transform hover:-translate-y-1 transition-all duration-300 hover:shadow-2xl">
                    <div class="bg-[#EF4444] p-4">
                        <div class="flex items-center justify-between">
                            <div class="bg-white/20 rounded-full p-3">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                            </div>
                            <span class="text-white/80 text-sm font-medium bg-white/20 px-3 py-1 rounded-full">+8%</span>
                        </div>
                    </div>
                    <div class="p-5">
                        <p class="text-4xl font-black text-gray-800">{{ $restaurantes->count() }}</p>
                        <p class="text-gray-500 font-medium mt-1">Total Restaurantes</p>
                        <div class="mt-3 flex items-center text-sm text-green-600">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span>3 nuevos esta semana</span>
                        </div>
                    </div>
                </div>

                <!-- Reservas Hoy -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden transform hover:-translate-y-1 transition-all duration-300 hover:shadow-2xl">
                    <div class="bg-gradient-to-r from-emerald-500 to-teal-500 p-4">
                        <div class="flex items-center justify-between">
                            <div class="bg-white/20 rounded-full p-3">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <span class="text-white/80 text-sm font-medium bg-white/20 px-3 py-1 rounded-full">Hoy</span>
                        </div>
                    </div>
                    <div class="p-5">
                        <p class="text-4xl font-black text-gray-800">{{ $reservasHoy ?? 0 }}</p>
                        <p class="text-gray-500 font-medium mt-1">Reservas Hoy</p>
                        <div class="mt-3 flex items-center text-sm text-blue-600">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>5 pendientes</span>
                        </div>
                    </div>
                </div>

                <!-- Balance -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden transform hover:-translate-y-1 transition-all duration-300 hover:shadow-2xl">
                    <div class="bg-gradient-to-r from-purple-500 to-indigo-500 p-4">
                        <div class="flex items-center justify-between">
                            <div class="bg-white/20 rounded-full p-3">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <span class="text-white/80 text-sm font-medium bg-white/20 px-3 py-1 rounded-full">MXN</span>
                        </div>
                    </div>
                    <div class="p-5">
                        <p class="text-4xl font-black text-gray-800">$0<span class="text-2xl">.00</span></p>
                        <p class="text-gray-500 font-medium mt-1">Balance</p>
                        <div class="mt-3">
                            <span class="text-xs bg-purple-100 text-purple-700 px-2 py-1 rounded-full font-medium">Próximamente</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sección de Restaurantes -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="bg-[#FF462D] p-6">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                        <div class="flex items-center space-x-4">
                            <div class="bg-white/20 rounded-xl p-3">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-white">Gestión de Restaurantes</h3>
                                <p class="text-white/80 text-sm">{{ $restaurantes->count() }} restaurantes registrados</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="relative">
                                <input type="text" id="buscarRestaurante" placeholder="Buscar restaurante..." class="pl-10 pr-4 py-2.5 rounded-full border-0 bg-white/20 text-white placeholder-white/60 focus:bg-white/30 focus:ring-2 focus:ring-white/50 transition-all w-64">
                                <svg class="w-5 h-5 text-white/60 absolute left-3 top-1/2 transform -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                            <a href="{{ route('admin.restaurantes.create') }}" class="inline-flex items-center px-5 py-2.5 bg-white text-[#F87171] rounded-full text-sm font-bold hover:bg-gray-100 transition-all shadow-lg">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Añadir
                            </a>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    @if($restaurantes->isEmpty())
                        <div class="text-center py-16">
                            <div class="bg-gray-100 rounded-full w-24 h-24 flex items-center justify-center mx-auto mb-4">
                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                            </div>
                            <h4 class="text-xl font-bold text-gray-700">No hay restaurantes aún</h4>
                            <p class="text-gray-500 mt-2">Comienza agregando tu primer restaurante</p>
                            <a href="{{ route('admin.restaurantes.create') }}" class="inline-flex items-center mt-4 px-6 py-3 bg-gradient-to-r from-[#F87171] to-[#FB923C] text-white rounded-full font-bold hover:shadow-lg transition-all">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Agregar Restaurante
                            </a>
                        </div>
                    @else
                        <!-- Vista de Grid de Restaurantes -->
                        <div id="gridRestaurantes" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($restaurantes as $rest)
                                <div class="tarjeta-restaurante bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 group"
                                    data-nombre="{{ strtolower($rest->nombre) }}"
                                    data-ciudad="{{ strtolower($rest->ciudad ?? '') }}"
                                    data-tipo="{{ strtolower($rest->tipo_comida ?? '') }}">
                                    <div class="relative">
                                        <img src="{{ asset($rest->imagen_url) }}" alt="{{ $rest->nombre }}" class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300">
                                        <div class="absolute top-3 right-3">
                                            @if($rest->activo)
                                                <span class="px-3 py-1 bg-green-500 text-white text-xs font-bold rounded-full shadow-lg">Activo</span>
                                            @else
                                                <span class="px-3 py-1 bg-red-500 text-white text-xs font-bold rounded-full shadow-lg">Inactivo</span>
                                            @endif
                                        </div>
                                        <div class="absolute top-3 left-3">
                                            <button class="p-2 bg-white/90 rounded-full shadow-lg hover:bg-white transition-colors">
                                                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="p-5">
                                        <h4 class="text-lg font-bold text-gray-800 truncate">{{ $rest->nombre }}</h4>
                                        <div class="flex items-center text-gray-500 text-sm mt-2">
                                            <svg class="w-4 h-4 mr-1 text-[#F87171]" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                                            </svg>
                                            {{ $rest->ciudad ?? 'Sin ubicación' }}
                                        </div>
                                        <div class="flex items-center text-gray-500 text-sm mt-1">
                                            <svg class="w-4 h-4 mr-1 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                            </svg>
                                            Dueño ID: {{ $rest->id_usuario_dueno ?? 'Sin asignar' }}
                                        </div>
                                        <div class="flex space-x-2 mt-4">
                                            <a href="{{ route('admin.restaurantes.edit', $rest->id_restaurante) }}" class="flex-1 inline-flex items-center justify-center px-4 py-2 bg-blue-500 text-white rounded-xl text-sm font-semibold hover:bg-blue-600 transition-colors">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                                Editar
                                            </a>
                                            <form action="{{ route('admin.restaurantes.toggleActivo', $rest->id_restaurante) }}" method="POST" class="flex-1">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2 {{ $rest->activo ? 'bg-red-100 text-red-600 hover:bg-red-200' : 'bg-green-100 text-green-600 hover:bg-green-200' }} rounded-xl text-sm font-semibold transition-colors">
                                                    @if($rest->activo)
                                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path>
                                                        </svg>
                                                        Desactivar
                                                    @else
                                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                        </svg>
                                                        Activar
                                                    @endif
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div id="sinResultadosRestaurantes" class="hidden text-center py-12">
                <div class="bg-gray-100 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <h4 class="text-lg font-bold text-gray-700">No se encontraron restaurantes</h4>
                <p class="text-gray-500 mt-1">Intenta con otro término de búsqueda</p>
            </div>

            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="bg-gradient-to-r from-blue-500 to-indigo-600 p-6">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                        <div class="flex items-center space-x-4">
                            <div class="bg-white/20 rounded-xl p-3">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-white">Gestión de Usuarios</h3>
                                <p class="text-white/80 text-sm">{{ $usuarios->count() }} usuarios registrados</p>
                            </div>
                        </div>
                        <div class="relative">
                            <input type="text" placeholder="Buscar usuario..." class="pl-10 pr-4 py-2.5 rounded-full border-0 bg-white/20 text-white placeholder-white/60 focus:bg-white/30 focus:ring-2 focus:ring-white/50 transition-all w-64">
                            <svg class="w-5 h-5 text-white/60 absolute left-3 top-1/2 transform -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    @if($usuarios->isEmpty())
                        <div class="text-center py-16">
                            <div class="bg-gray-100 rounded-full w-24 h-24 flex items-center justify-center mx-auto mb-4">
                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                            </div>
                            <h4 class="text-xl font-bold text-gray-700">No hay usuarios aún</h4>
                            <p class="text-gray-500 mt-2">Los usuarios aparecerán aquí cuando se registren</p>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full">
                                <thead>
                                    <tr class="bg-gradient-to-r from-gray-50 to-gray-100">
                                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider rounded-tl-xl">Usuario</th>
                                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Email</th>
                                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Rol</th>
                                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Estado</th>
                                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-600 uppercase tracking-wider rounded-tr-xl">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($usuarios as $user)
                                        <tr class="hover:bg-blue-50/50 transition-colors duration-150">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="flex-shrink-0 h-12 w-12">
                                                        <div class="h-12 w-12 rounded-full bg-gradient-to-br from-[#F87171] to-[#FB923C] flex items-center justify-center text-white font-bold text-lg shadow-md">
                                                            {{ strtoupper(substr($user->nombre, 0, 1)) }}
                                                        </div>
                                                    </div>
                                                    <div class="ml-4">
                                                        <div class="text-sm font-bold text-gray-900">{{ $user->nombre }}</div>
                                                        <div class="text-xs text-gray-500">Registrado hace 3 días</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center text-sm text-gray-600">
                                                    <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                                    </svg>
                                                    {{ $user->email }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @php $rol = $user->getRoleNames()->first() ?? 'Sin Rol'; @endphp
                                                @if($rol == 'admin')
                                                    <span class="px-3 py-1.5 inline-flex text-xs leading-5 font-bold rounded-full bg-purple-100 text-purple-700 border border-purple-200">
                                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        Admin
                                                    </span>
                                                @elseif($rol == 'dueno')
                                                    <span class="px-3 py-1.5 inline-flex text-xs leading-5 font-bold rounded-full bg-orange-100 text-orange-700 border border-orange-200">
                                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        Dueño
                                                    </span>
                                                @elseif($rol == 'cliente')
                                                    <span class="px-3 py-1.5 inline-flex text-xs leading-5 font-bold rounded-full bg-blue-100 text-blue-700 border border-blue-200">
                                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        Cliente
                                                    </span>
                                                @else
                                                    <span class="px-3 py-1.5 inline-flex text-xs leading-5 font-bold rounded-full bg-gray-100 text-gray-600 border border-gray-200">
                                                        {{ $rol }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($user->esta_bloqueado)
                                                    <span class="px-3 py-1.5 inline-flex items-center text-xs leading-5 font-bold rounded-full bg-red-100 text-red-700 border border-red-200">
                                                        <span class="w-2 h-2 bg-red-500 rounded-full mr-2 animate-pulse"></span>
                                                        Bloqueado
                                                    </span>
                                                @else
                                                    <span class="px-3 py-1.5 inline-flex items-center text-xs leading-5 font-bold rounded-full bg-green-100 text-green-700 border border-green-200">
                                                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                                                        Activo
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                <div class="flex justify-end space-x-2">
                                                    <a href="#" class="inline-flex items-center p-2 bg-blue-100 text-blue-600 rounded-lg hover:bg-blue-200 transition-colors" title="Editar">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                        </svg>
                                                    </a>
                                                    <a href="#" class="inline-flex items-center p-2 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 transition-colors" title="Ver detalles">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                        </svg>
                                                    </a>
                                                    @if($user->esta_bloqueado)
                                                        <a href="#" class="inline-flex items-center p-2 bg-green-100 text-green-600 rounded-lg hover:bg-green-200 transition-colors" title="Desbloquear">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"></path>
                                                            </svg>
                                                        </a>
                                                    @else
                                                        <a href="#" class="inline-flex items-center p-2 bg-red-100 text-red-600 rounded-lg hover:bg-red-200 transition-colors" title="Bloquear">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                                            </svg>
                                                        </a>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-gradient-to-r from-slate-800 to-slate-900 rounded-2xl shadow-xl p-8">
                <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                    <div class="text-center md:text-left">
                        <h3 class="text-xl font-bold text-white">¿Necesitas ayuda con la gestión?</h3>
                        <p class="text-slate-400 mt-1">Consulta nuestra documentación o contacta soporte técnico</p>
                    </div>
                    <div class="flex flex-wrap justify-center gap-3">
                        <a href="#" class="inline-flex items-center px-5 py-2.5 bg-white/10 text-white rounded-full text-sm font-semibold hover:bg-white/20 transition-all border border-white/20">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                            Documentación
                        </a>
                        <a href="#" class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-[#F87171] to-[#FB923C] text-white rounded-full text-sm font-bold hover:shadow-lg transition-all">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                            Soporte Técnico
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const inputBuscar = document.getElementById('buscarRestaurante');
            const gridRestaurantes = document.getElementById('gridRestaurantes');
            const sinResultados = document.getElementById('sinResultadosRestaurantes');

            if (inputBuscar && gridRestaurantes) {
                inputBuscar.addEventListener('input', function() {
                    const termino = this.value.toLowerCase().trim();
                    const tarjetas = gridRestaurantes.querySelectorAll('.tarjeta-restaurante');
                    let encontrados = 0;

                    tarjetas.forEach(function(tarjeta) {
                        const nombre = tarjeta.dataset.nombre || '';
                        const ciudad = tarjeta.dataset.ciudad || '';
                        const tipo = tarjeta.dataset.tipo || '';

                        if (nombre.includes(termino) || ciudad.includes(termino) || tipo.includes(termino)) {
                            tarjeta.style.display = '';
                            encontrados++;
                        } else {
                            tarjeta.style.display = 'none';
                        }
                    });

                    if (sinResultados) {
                        if (encontrados === 0 && termino !== '') {
                            sinResultados.classList.remove('hidden');
                            gridRestaurantes.classList.add('hidden');
                        } else {
                            sinResultados.classList.add('hidden');
                            gridRestaurantes.classList.remove('hidden');
                        }
                    }
                });
            }
        });
    </script>
</x-app-layout>
