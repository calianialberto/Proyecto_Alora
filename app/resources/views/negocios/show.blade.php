<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detalle de Negocio') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-2">
                <p><strong>ID:</strong> {{ $negocio->id }}</p>
                <p><strong>Nombre:</strong> {{ $negocio->nombre }}</p>
                <p><strong>Categoría:</strong> {{ $negocio->categoria->nombre ?? '-' }}</p>
                <p><strong>Ciudad:</strong> {{ $negocio->ciudad ?? '-' }}</p>
                <p><strong>Teléfono:</strong> {{ $negocio->telefono ?? '-' }}</p>
                <p><strong>Descripción:</strong> {{ $negocio->descripcion ?? '-' }}</p>
                <div class="pt-4">
                    <a href="{{ route('negocios.index') }}" class="px-4 py-2 bg-gray-200 rounded-md">Volver</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>