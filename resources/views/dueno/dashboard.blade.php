<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-3">
            <div class="bg-gradient-to-br from-orange-500 to-red-500 p-2 rounded-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
            </div>
            <div>
                <h2 class="font-bold text-2xl text-gray-800">Panel de Dueño</h2>
                <p class="text-sm text-gray-500">Administra tus reservaciones</p>
            </div>
        </div>
    </x-slot>

    <div class="bg-[#FF462D] py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="text-white mb-4 md:mb-0">
                    <h1 class="text-3xl font-bold">Mis Reservaciones</h1>
                    <p class="text-white/80 mt-1">Gestiona confirmaciones y reportes de asistencia</p>
                </div>
                <div class="flex space-x-3">
                    <a href="#" class="inline-flex items-center px-5 py-2.5 bg-white text-[#F87171] rounded-full text-sm font-bold hover:bg-gray-100 transition-all shadow-lg">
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

            @if (session('success'))
                <div class="-mt-16 mb-6 p-4 bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 rounded-lg shadow-md flex items-start">
                    <svg class="w-6 h-6 text-green-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m7 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 -mt-16">
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden transform hover:-translate-y-1 transition-all duration-300">
                    <div class="bg-gradient-to-r from-orange-500 to-red-500 p-4">
                        <div class="flex items-center justify-between">
                            <div class="bg-white/20 rounded-full p-3">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="p-5">
                        <p class="text-4xl font-black text-gray-800">{{ $reservaciones->where('estado', 'pendiente')->count() }}</p>
                        <p class="text-gray-500 font-medium mt-1">Pendientes</p>
                        <div class="mt-3 flex items-center text-sm text-orange-600">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                            </svg>
                            <span>Requieren atención</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-xl overflow-hidden transform hover:-translate-y-1 transition-all duration-300">
                    <div class="bg-gradient-to-r from-green-500 to-emerald-500 p-4">
                        <div class="flex items-center justify-between">
                            <div class="bg-white/20 rounded-full p-3">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="p-5">
                        <p class="text-4xl font-black text-gray-800">{{ $reservaciones->where('estado', 'asistio')->count() }}</p>
                        <p class="text-gray-500 font-medium mt-1">Confirmadas</p>
                        <div class="mt-3 flex items-center text-sm text-green-600">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span>Clientes asistieron</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-xl overflow-hidden transform hover:-translate-y-1 transition-all duration-300">
                    <div class="bg-gradient-to-r from-blue-500 to-indigo-500 p-4">
                        <div class="flex items-center justify-between">
                            <div class="bg-white/20 rounded-full p-3">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="p-5">
                        <p class="text-4xl font-black text-gray-800">{{ $reservaciones->count() }}</p>
                        <p class="text-gray-500 font-medium mt-1">Total Reservas</p>
                        <div class="mt-3 flex items-center text-sm text-blue-600">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                            <span>Historial completo</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="bg-[#FF462D] p-6">
                    <div class="flex items-center space-x-4">
                        <div class="bg-white/20 rounded-xl p-3">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-white">Lista de Reservaciones</h3>
                            <p class="text-white/80 text-sm">{{ $reservaciones->count() }} reservaciones registradas</p>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    @if($reservaciones->isEmpty())
                        <div class="text-center py-16">
                            <div class="bg-gray-100 rounded-full w-24 h-24 flex items-center justify-center mx-auto mb-4">
                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <h4 class="text-xl font-bold text-gray-700">No hay reservaciones</h4>
                            <p class="text-gray-500 mt-2">Aún no tienes reservaciones pendientes o pasadas</p>
                        </div>
                    @else
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            @foreach($reservaciones as $res)
                                <div class="bg-white border border-gray-200 rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden group">
                                    <div class="flex items-center p-5 bg-gradient-to-r from-orange-50 to-blue-50 border-b border-gray-100 group-hover:from-orange-100 group-hover:to-blue-100 transition-colors">
                                        <div class="relative flex-shrink-0">
                                            <img src="{{ asset($res->restaurante->imagen_url) }}" alt="{{ $res->restaurante->nombre }}" class="w-20 h-20 object-cover rounded-xl shadow-md border-2 border-white">
                                            <div class="absolute -bottom-1 -right-1 bg-white rounded-full p-1.5 shadow-md">
                                                <svg class="w-4 h-4 text-orange-600" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <h4 class="text-lg font-bold text-gray-900">{{ $res->restaurante->nombre }}</h4>
                                            <p class="text-sm text-gray-500">{{ $res->usuario->nombre ?? 'Cliente no disponible' }}</p>
                                        </div>
                                    </div>

                                    <div class="p-5 space-y-4">
                                        <div class="grid grid-cols-2 gap-4">
                                            <div class="bg-orange-50 p-3 rounded-xl">
                                                <p class="text-xs font-semibold text-orange-600 uppercase tracking-wider mb-1">Fecha y Hora</p>
                                                <p class="text-sm font-bold text-gray-900">{{ \Carbon\Carbon::parse($res->fecha_hora)->format('d M Y') }}</p>
                                                <p class="text-xs text-gray-600">{{ \Carbon\Carbon::parse($res->fecha_hora)->format('h:i A') }}</p>
                                            </div>
                                            <div class="bg-blue-50 p-3 rounded-xl">
                                                <p class="text-xs font-semibold text-blue-600 uppercase tracking-wider mb-1">Personas</p>
                                                <p class="text-sm font-bold text-gray-900">{{ $res->cantidad_personas }}</p>
                                                <p class="text-xs text-gray-600">{{ $res->cantidad_personas == 1 ? 'persona' : 'personas' }}</p>
                                            </div>
                                        </div>

                                        <div class="pt-3 border-t border-gray-100">
                                            @if($res->estado == 'pendiente')
                                                <span class="px-3 py-1.5 inline-flex items-center text-xs font-bold rounded-full bg-orange-100 text-orange-700 border border-orange-200">
                                                    <span class="w-2 h-2 bg-orange-500 rounded-full mr-2 animate-pulse"></span>
                                                    Pendiente
                                                </span>
                                            @elseif($res->estado == 'asistio')
                                                <span class="px-3 py-1.5 inline-flex items-center text-xs font-bold rounded-full bg-green-100 text-green-700 border border-green-200">
                                                    <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                                                    Asistió
                                                </span>
                                            @elseif($res->estado == 'no_asistio')
                                                <span class="px-3 py-1.5 inline-flex items-center text-xs font-bold rounded-full bg-red-100 text-red-700 border border-red-200">
                                                    <span class="w-2 h-2 bg-red-500 rounded-full mr-2"></span>
                                                    No Asistió
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    @if($res->estado == 'pendiente')
                                        <div class="flex gap-3 p-5 bg-gradient-to-r from-gray-50 to-gray-100 border-t border-gray-200">
                                            <form action="{{ route('dueno.reservas.confirmar', $res->id_reservacion) }}" method="POST" class="flex-1">
                                                @csrf
                                                <button type="submit" class="w-full flex justify-center items-center px-4 py-2.5 bg-gradient-to-r from-green-600 to-emerald-600 text-white text-sm font-bold rounded-xl hover:from-green-700 hover:to-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-all shadow-md hover:shadow-lg">
                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                    </svg>
                                                    Confirmar
                                                </button>
                                            </form>
                                            <form action="{{ route('dueno.reservas.reportar', $res->id_reservacion) }}" method="POST" class="flex-1">
                                                @csrf
                                                <button type="submit" class="w-full flex justify-center items-center px-4 py-2.5 bg-gradient-to-r from-red-600 to-rose-600 text-white text-sm font-bold rounded-xl hover:from-red-700 hover:to-rose-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-all shadow-md hover:shadow-lg">
                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                    </svg>
                                                    Reportar
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-gradient-to-r from-slate-800 to-slate-900 rounded-2xl shadow-xl p-8">
                <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                    <div class="text-center md:text-left">
                        <h3 class="text-xl font-bold text-white">¿Necesitas ayuda?</h3>
                        <p class="text-slate-400 mt-1">Consulta nuestra documentación o contacta soporte</p>
                    </div>
                    <div class="flex gap-3">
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
                            Soporte
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
