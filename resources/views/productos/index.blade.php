<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Gestión de Productos — TechStore S.A.C.
            </h2>
            <a href="{{ route('productos.create') }}"
               class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-md text-sm">
                + Nuevo Producto
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-800 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">ID</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Código</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Nombre</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Categoría</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Precio (S/)</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Stock</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Estado</th>
                                <th class="px-4 py-3 text-center font-semibold text-gray-700">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($productos as $producto)
                                <tr>
                                    <td class="px-4 py-3">{{ $producto->id }}</td>
                                    <td class="px-4 py-3 font-mono font-semibold">{{ $producto->codigo }}</td>
                                    <td class="px-4 py-3">{{ $producto->nombre }}</td>
                                    <td class="px-4 py-3">{{ $producto->categoria }}</td>
                                    <td class="px-4 py-3">S/ {{ number_format($producto->precio, 2) }}</td>
                                    <td class="px-4 py-3">{{ $producto->stock }}</td>
                                    <td class="px-4 py-3">
                                        @if ($producto->estado === 'Activo')
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                Activo
                                            </span>
                                        @else
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                                Inactivo
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-center space-x-2">
                                        <a href="{{ route('productos.edit', $producto) }}"
                                           class="inline-block bg-amber-500 hover:bg-amber-600 text-white px-3 py-1 rounded text-xs font-semibold">
                                            Editar
                                        </a>
                                        <form action="{{ route('productos.destroy', $producto) }}" method="POST" class="inline-block"
                                              onsubmit="return confirm('¿Seguro que deseas eliminar este producto?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs font-semibold">
                                                Eliminar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-6 text-center text-gray-500">
                                        No hay productos registrados todavía. Haz clic en "+ Nuevo Producto" para agregar el primero.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
