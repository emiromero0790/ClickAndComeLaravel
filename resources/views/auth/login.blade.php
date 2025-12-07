<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <h2 class="text-2xl font-bold text-gray-900 mb-6">
        Inicia sesión:
    </h2>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <x-input-label for="email" value="DIRECCIÓN DE EMAIL*" />
            <x-text-input id="email" class="block mt-1 w-full"
                            type="email"
                            name="email"
                            :value="old('email')"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="Dirección de email" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="CONTRASEÑA*" />
            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Contraseña" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-6">
            <x-primary-button class="w-full justify-center text-lg">
                Continuar
            </x-primary-button>
        </div>

        <div class="text-center mt-6">
            @if (Route::has('password.request'))
                <a class="text-sm font-medium text-blue-600 hover:text-blue-500"
                   href="{{ route('password.request') }}">
                    ¿Has Olvidado La Contraseña?
                </a>
            @endif
        </div>

        <div class="text-center mt-4">
            <span class="text-sm text-gray-600">¿No tienes una cuenta? </span>
            <a class_="{{ route('register') }}">
                Registrarse
            </a>
        </div>

    </form>
</x-guest-layout>
