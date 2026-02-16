@extends('layouts.app')

@section('title', 'Crear Producto')

@section('content')

<div class="max-w-xl mx-auto bg-gray-900 rounded-xl shadow border border-gray-700 p-6">

    <h1 class="text-2xl font-bold text-white mb-6">
        ➕ Crear Producto
    </h1>

    <form method="POST" action="{{ route('productos.store') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm text-gray-300 mb-1">Nombre</label>
            <input
                type="text"
                name="nombre"
                class="w-full rounded bg-gray-800 border border-gray-700 text-white px-3 py-2"
                required
            >
        </div>

        <div>
            <label class="block text-sm text-gray-300 mb-1">Precio</label>
            <input
                type="number"
                name="precio"
                class="w-full rounded bg-gray-800 border border-gray-700 text-white px-3 py-2"
                required
            >
        </div>

        <div>
            <label class="block text-sm text-gray-300 mb-1">Descripción</label>
            <textarea
                name="descripcion"
                class="w-full rounded bg-gray-800 border border-gray-700 text-white px-3 py-2"
                required
            ></textarea>
        </div>

        <div>
            <label class="block text-sm text-gray-300 mb-1">Stock</label>
            <input
                type="number"
                name="stock"
                class="w-full rounded bg-gray-800 border border-gray-700 text-white px-3 py-2"
                required
            >
        </div>

        <div class="flex justify-between">
            <a
                href="{{ route('productos.index') }}"
                class="text-gray-400 hover:underline"
            >
                Cancelar
            </a>

            <button
                type="submit"
                class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg"
            >
                Guardar
            </button>
        </div>

    </form>

</div>

@endsection
