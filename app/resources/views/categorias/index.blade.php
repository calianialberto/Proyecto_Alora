<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Categorías') }}
            </h2>
            <a href="{{ route('categorias.create') }}" class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm">
                Nueva Categoría
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Alias</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Icono</th>
                            <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($categorias as $categoria)
                            <tr>
                                <td class="px-4 py-2">{{ $categoria->id }}</td>
                                <td class="px-4 py-2">{{ $categoria->nombre }}</td>
                                <td class="px-4 py-2">{{ $categoria->alias }}</td>
                                <td class="px-4 py-2">{{ $categoria->icono ?? '-' }}</td>
                                <td class="px-4 py-2 text-right space-x-2">
                                    <a href="{{ route('categorias.show', $categoria) }}" class="text-blue-600">Ver</a>
                                    <a href="{{ route('categorias.edit', $categoria) }}" class="text-indigo-600">Editar</a>
                                    <form action="{{ route('categorias.destroy', $categoria) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600" onclick="return confirm('¿Eliminar categoría?')">
                                            Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>