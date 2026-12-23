<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detalle de Categoría') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-2">
                <p><strong>ID:</strong> {{ $categoria->id }}</p>
                <p><strong>Nombre:</strong> {{ $categoria->nombre }}</p>
                <p><strong>Alias:</strong> {{ $categoria->alias }}</p>
                <p><strong>Icono:</strong> {{ $categoria->icono ?? '-' }}</p>
                <div class="pt-4">
                    <a href="{{ route('categorias.index') }}" class="px-4 py-2 bg-gray-200 rounded-md">Volver</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>