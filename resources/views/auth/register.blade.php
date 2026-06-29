<x-guest-layout>
    <!-- Encabezado del formulario para darle mejor presentación -->
    <div class="mb-6 text-center">
        <h2 class="text-2xl font-bold text-gray-800">Crear una cuenta</h2>
        <p class="text-sm text-gray-600">Por favor, ingresa tus datos para registrarte</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Contenedor en Grid: 1 columna en móvil, 2 columnas en pantallas medianas/grandes -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            
            <!-- Name -->
            <div class="md:col-span-2">
                <x-input-label for="name" :value="__('Nombre Completo')" />
                <x-text-input id="name" class="block mt-1 w-full shadow-sm" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Correo Electrónico')" />
                <x-text-input id="email" class="block mt-1 w-full shadow-sm" type="email" name="email" :value="old('email')" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Teléfono (Actividad Práctica) -->
            <div>
                <x-input-label for="telefono" :value="__('Teléfono Móvil')" />
                <x-text-input id="telefono" class="block mt-1 w-full shadow-sm" type="text" name="telefono" :value="old('telefono')" required placeholder="Ej. 5512345678" />
                <x-input-error :messages="$errors->get('telefono')" class="mt-2" />
            </div>

            <!-- Password -->
            <div>
                <x-input-label for="password" :value="__('Contraseña')" />
                <x-text-input id="password" class="block mt-1 w-full shadow-sm"
                                type="password"
                                name="password"
                                required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Confirm Password -->
            <div>
                <x-input-label for="password_confirmation" :value="__('Confirmar Contraseña')" />
                <x-text-input id="password_confirmation" class="block mt-1 w-full shadow-sm"
                                type="password"
                                name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

        </div>

        <!-- Botones de Acción inferiores -->
        <div class="flex items-center justify-between mt-6 pt-4 border-t border-gray-100">
            <a class="underline text-sm text-gray-600 hover:text-indigo-600 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition ease-in-out duration-150" href="{{ route('login') }}">
                {{ __('¿Ya estás registrado?') }}
            </a>

            <x-primary-button class="ms-4 bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-900 focus:ring-indigo-500">
                {{ __('Registrar Cuenta') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>