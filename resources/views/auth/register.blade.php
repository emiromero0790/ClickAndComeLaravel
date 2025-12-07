<x-guest-layout>

    <div class->
        <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-500">
            Crea una cuenta para continuar,
        </h2>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
            Vamos a recopilar un poco de información básica para que los restaurantes sepan quién eres.
        </p>
        <p class="mt-2 text-sm text-gray-500 dark:text-gray-500">
            Los campos obligatorios se indican con un asterisco (*).
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="mt-8">
        @csrf

        <div>
            <x-input-label for="name" value="NOMBRE*" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Nombre" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="telefono" value="NÚMERO DE TELÉFONO MÓVIL*" />
            <x-text-input id="telefono" class="block mt-1 w-full" type="tel" name="telefono" :value="old('telefono')" required autocomplete="tel" placeholder="Número de teléfono móvil" />
            <x-input-error :messages="$errors->get('telefono')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="email" value="EMAIL*" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="Dirección de email" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="CONTRASEÑA*" />
            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password"
                            placeholder="Contraseña" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" value="CONFIRMAR CONTRASEÑA*" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation"
                            required autocomplete="new-password"
                            placeholder="Confirma tu contraseña" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="block mt-4">
            <label for="terms" class="inline-flex items-center">
                <input id="terms" type="checkbox" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800" name="terms" required>
                <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">He leído y acepto la <a href="#" class="underline">Política de privacidad y las condiciones del servicio</a></span>
            </label>
            <x-input-error :messages="$errors->get('terms')" class="mt-2" />
        </div>

        <div class="mt-4 p-3 bg-gray-50 border border-gray-300 rounded-md">
            <div class="flex items-center justify-between">

                <div class="flex items-center">
                    <input id="captcha_check" type="checkbox" name="captcha_check" required
                           class="rounded border-gray-400 text-indigo-600 shadow-sm focus:ring-indigo-500 h-6 w-6">
                    <label for="captcha_check" class="ms-3 text-sm text-gray-900">
                        No soy un robot
                    </label>
                </div>

                <div class="text-center">
                    <img src="https://www.gstatic.com/recaptcha/api2/logo_48.png" alt="reCAPTCHA Logo" class="w-8 h-8 inline-block">
                    <div class="text-xs text-gray-400" style="font-size: 0.7rem;">reCAPTCHA</div>
                    <div class="text-xs text-gray-400" style="font-size: 0.6rem;">
                        <a href="#" class="hover:underline">Privacidad</a> - <a href="#" class="hover:underline">Términos</a>
                    </div>
                </div>

            </div>
        </div>
        <div class="flex items-center justify-end mt-4">
            <x-primary-button class="w-full justify-center text-lg">
                Crear cuenta
            </x-primary-button>
        </div>

        <div class="text-center mt-4">
             <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('login') }}">
                ¿Ya tienes una cuenta? Inicia sesión
            </a>
        </div>
    </form>
</x-guest-layout>
