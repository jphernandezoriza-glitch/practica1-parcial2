<x-guest-layout>
    <!-- Encabezado del formulario uniforme con el Registro -->
    <div class="mb-6 text-center">
        <h2 class="text-2xl font-bold text-gray-800">Iniciar Sesión</h2>
        <p class="text-sm text-gray-600">Por favor, ingresa tus credenciales para acceder</p>
    </div>

    <!-- Session Status (Alertas nativas de Laravel por si hay errores previos) -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Contenedor en una sola columna limpia -->
        <div class="space-y-4">
            
            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Correo Electrónico')" />
                <x-text-input id="email" class="block mt-1 w-full shadow-sm" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div>
                <x-input-label for="password" :value="__('Contraseña')" />
                <x-text-input id="password" class="block mt-1 w-full shadow-sm"
                                type="password"
                                name="password"
                                required autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember Me -->
            <div class="block">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                    <span class="ms-2 text-sm text-gray-600">{{ __('Recordarme en este equipo') }}</span>
                </label>
            </div>

        </div>

        <!-- Botones y Enlaces inferiores con estructura idéntica -->
        <div class="flex flex-col space-y-3 sm:space-y-0 sm:flex-row sm:items-center sm:justify-between mt-6 pt-4 border-t border-gray-100">
            <div class="flex flex-col space-y-1">
                @if (Route::has('password.request'))
                    <a class="underline text-xs text-gray-600 hover:text-indigo-600 rounded-md focus:outline-none" href="{{ route('password.request') }}">
                        {{ __('¿Olvidaste tu contraseña?') }}
                    </a>
                @endif
                <a class="underline text-xs text-gray-600 hover:text-indigo-600 rounded-md focus:outline-none" href="{{ route('register') }}">
                    {{ __('¿No tienes cuenta? Regístrate aquí') }}
                </a>
            </div>

            <x-primary-button class="sm:ms-4 justify-center bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-900 focus:ring-indigo-500">
                {{ __('Ingresar al Sistema') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>