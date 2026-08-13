<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Registrar o Buscar Nave') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 space-y-6">
                <div>
                    <h3 class="text-lg font-medium text-gray-900">Ingrese la Señal de Llamada de la Embarcación</h3>
                    <p class="text-sm text-gray-600 mt-1">
                        El sistema verificará automáticamente si la nave ya cuenta con una ficha técnica registrada o si debe crearse una nueva en una pestaña nueva.
                    </p>
                </div>

                <!-- Formulario con target="_blank" para abrir en pestaña nueva -->
                <form action="{{ route('naves.procesar-busqueda') }}" method="POST" target="_blank" class="space-y-4">
                    @csrf
                    <div>
                        <label for="senal_llamada" class="block text-sm font-medium text-gray-700">Señal de Llamada</label>
                        <input type="text" name="senal_llamada" id="senal_llamada" required placeholder="Ej: CB1234" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border p-2 uppercase">
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('dashboard') }}" class="btn bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300">Cancelar</a>
                        <button type="submit" class="btn bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 font-semibold">Continuar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>