<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Categoría') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('categorias.update', $categoria) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nombre</label>
                        <input type="text" name="nombre" value="{{ old('nombre', $categoria->nombre) }}" required class="mt-1 block w-full rounded-md border-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Alias</label>
                        <input type="text" name="alias" value="{{ old('alias', $categoria->alias) }}" required class="mt-1 block w-full rounded-md border-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Icono</label>
                        <input type="text" name="icono" value="{{ old('icono', $categoria->icono) }}" class="mt-1 block w-full rounded-md border-gray-300">
                    </div>
                    <div class="flex justify-end space-x-2">
                        <a href="{{ route('categorias.index') }}" class="px-4 py-2 bg-gray-200 rounded-md">Cancelar</a>
                        <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-md">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>