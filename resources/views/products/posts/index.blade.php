@extends('layouts.app')

@section('title', 'Listado de Productos')

@section('content')

<div class="max-w-6xl mx-auto">
     {{-- Mensaje de confirmación --}}
    @if(session('success'))
        <div class="mb-4 bg-green-900 border border-green-700 text-green-200 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-white">
            📦 Inventario de Productos
        </h1>

        <a
            href="{{ route('productos.create') }}"
            class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg transition"
        >
            ➕ Nuevo Producto
        </a>
    </div>

    <div class="overflow-x-auto bg-gray-900 rounded-xl shadow border border-gray-700">
        <table class="min-w-full text-sm text-gray-300">
            <thead class="bg-gray-800 text-gray-200 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">Nombre</th>
                    <th class="px-4 py-3 text-left">Precio</th>
                    <th class="px-4 py-3 text-left">Stock</th>
                    <th class="px-4 py-3 text-center">Acciones</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($productos as $producto)
                <tr class="border-b border-gray-700 hover:bg-gray-800 transition">
                    <td class="px-4 py-3">{{ $producto->nombre }}</td>
                    <td class="px-4 py-3">${{ number_format($producto->precio) }}</td>
                    <td class="px-4 py-3">{{ $producto->stock }}</td>
                    <td class="px-4 py-3 text-center space-x-2">
                        <a
                            href="{{ route('productos.show', $producto->id) }}"
                            class="text-indigo-400 hover:underline"
                        >
                            Ver
                        </a>
                        <a
                            href="{{ route('productos.edit', $producto->id) }}"
                            class="text-indigo-400 hover:underline"
                        >
                            Editar
                        </a>

                        <form
                        action="{{ route('productos.destroy', $producto->id) }}"
                        method="POST"
                        class="inline"
                        onsubmit="return confirm('¿Seguro que deseas eliminar este producto?')"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="text-red-400 hover:underline"
                        >
                            Eliminar
                        </button>
                    </form>

                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">
    {{ $productos->links() }}
    </div>

</div>


<script>
function confirmarEliminacion(id) {
    if (confirm("¿Seguro que deseas eliminar este producto?")) {
        alert("Producto " + id + " eliminado (simulado)");
    }
}
</script>

@endsection
