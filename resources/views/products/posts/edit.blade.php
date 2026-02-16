@extends('layouts.app')

@section('title', 'Editar Producto')

@section('content')

<div class="max-w-6xl mx-auto">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-white">
            ✏️ Editar Producto
        </h1>

        <a
            href="{{ route('productos.index') }}"
            class="text-indigo-400 hover:underline"
        >
            ⬅ Volver al listado
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-gray-900 rounded-xl shadow border border-gray-700 p-6 max-w-xl">

        <form
            action="{{ route('productos.update', $producto->id) }}"
            method="POST"
            class="space-y-5"
        >
            @csrf
            @method('PUT')

            <!-- Nombre -->
            <div>
                <label class="block text-sm text-gray-300 mb-1">
                    Nombre
                </label>
                <input
                    type="text"
                    name="nombre"
                    value="{{ $producto->nombre }}"
                    required
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-gray-100 focus:outline-none focus:ring focus:ring-indigo-500"
                >
            </div>

            <!-- Precio -->
            <div>
                <label class="block text-sm text-gray-300 mb-1">
                    Precio
                </label>
                <input
                    type="number"
                    name="precio"
                    value="{{ $producto->precio }}"
                    required
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-gray-100 focus:outline-none focus:ring focus:ring-indigo-500"
                >
            </div>

            <!-- Stock -->
            <div>
                <label class="block text-sm text-gray-300 mb-1">
                    Stock
                </label>
                <input
                    type="number"
                    name="stock"
                    value="{{ $producto->stock }}"
                    required
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-gray-100 focus:outline-none focus:ring focus:ring-indigo-500"
                >
            </div>

            <!-- Actions -->
            <div class="flex justify-end gap-3 pt-4">
                <a
                    href="{{ route('productos.index') }}"
                    class="px-4 py-2 rounded-lg border border-gray-600 text-gray-300 hover:bg-gray-800 transition"
                >
                    Cancelar
                </a>

                <button
                    type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg transition"
                >
                    Actualizar
                </button>
            </div>

        </form>
    </div>

</div>

@endsection
