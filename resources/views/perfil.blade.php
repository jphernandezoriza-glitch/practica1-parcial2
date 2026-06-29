<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">
            {{ __('Mi Perfil') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900">
                <h3 class="text-lg font-bold mb-4 text-indigo-600">Datos del Usuario</h3>
                
                <div class="space-y-2">
                    <p><strong>Nombre:</strong> {{ $user->name }}</p>
                    <p><strong>Correo:</strong> {{ $user->email }}</p>
                    <!-- Campo modificado para la actividad práctica -->
                    <p><strong>Teléfono:</strong> {{ $user->telefono ?? 'No registrado' }}</p>
                </div>

                <!-- Sección de Acciones / Cerrar Sesión -->
                <div class="mt-6 pt-4 border-t border-gray-100">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm text-red-600 hover:text-red-800 underline">
                            Cerrar Sesión
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>