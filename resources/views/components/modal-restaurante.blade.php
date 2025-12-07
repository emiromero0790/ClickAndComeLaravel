<div
    x-data="{ open: false, restaurante: {} }"
    x-on:open-modal.window="open = true; restaurante = $event.detail"
    x-show="open"
    x-transition
    class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50"
>
    <div
        class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md flex flex-col max-h-[85vh]"
        @click.outside="open = false"
    >

        <button
            @click="open = false"
            class="absolute top-3 right-3 text-gray-400 hover:text-gray-600 transition"
            title="Cerrar"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <div class="overflow-y-auto p-6 flex-1">
            <img
                :src="restaurante.imagen"
                alt="Imagen del restaurante"
                class="w-full h-48 object-cover rounded-xl mb-4"
            >

            <h2 class="text-2xl font-bold text-gray-800 mb-1" x-text="restaurante.nombre"></h2>
            <p class="text-gray-600 text-sm mb-3" x-text="`${restaurante.tipo} · ${restaurante.rango} · ${restaurante.ciudad}`"></p>

            <p class="text-gray-700 font-semibold mt-3">Dirección:</p>
            <p class="text-gray-600 mb-3" x-text="restaurante.direccion"></p>

            <template x-if="restaurante.direccion">
                <iframe
                    class="w-full h-64 rounded-lg"
                    style="border:0;"
                    loading="lazy"
                    allowfullscreen
                    referrerpolicy="no-referrer-when-downgrade"
                    :src="`https://www.google.com/maps?q=${encodeURIComponent(restaurante.direccion)}&output=embed`">
                </iframe>
            </template>

            <p class="text-blue-700 font-semibold mt-3">Descripción:</p>
            <p class="text-gray-600 mb-4" x-text="restaurante.descripcion"></p>

            <x-horarios :horarios="['11:00 AM', '11:15 AM']" color="blue" />
        </div>

        <div class="border-t border-gray-200 p-4 bg-gray-50 rounded-b-2xl">
            <button
                @click="open = false"
                class="w-full bg-green-500 hover:bg-green-600 text-white font-semibold py-2 rounded-lg transition"
            >
                Cerrar
            </button>
        </div>
    </div>
</div>

<style>
@keyframes fadeIn {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
}
.animate-fadeIn {
    animation: fadeIn 0.25s ease-out;
}

::-webkit-scrollbar {
    width: 8px;
}
::-webkit-scrollbar-thumb {
    background-color: #a1a1aa;
    border-radius: 8px;
}
::-webkit-scrollbar-thumb:hover {
    background-color: #6b7280;
}
::-webkit-scrollbar-track {
    background-color: #f3f4f6;
}
</style>
