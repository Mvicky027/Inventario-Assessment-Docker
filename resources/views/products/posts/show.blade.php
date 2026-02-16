@extends('layouts.app')

@section('title', 'Detalles del Producto')

@section('content')

<div class="flex min-h-screen items-center justify-center flex-col gap-5 min-w-full mx-auto bg-gray-900 rounded-xl shadow border border-gray-700 p-6">

    <h1 class="text-2xl font-bold text-white mb-4">
        📦 {{ $producto->nombre }}
    </h1>

    <div class="space-y-3 text-gray-300">
        <p>
            <span class="font-semibold text-gray-200">Precio:</span>
            ${{ number_format($producto->precio) }}
        </p>

        <p>
            <span class="font-semibold text-gray-200">Stock:</span>
            {{ $producto->stock }}
        </p>

        <p>
            <span class="font-semibold text-gray-200">Descripción:</span>
            {{ $producto->descripcion ?? 'Sin descripción' }}
        </p>
    </div>

    <div class="flex gap-4 mt-6">

        <a
            href="{{ route('productos.edit', $producto->id) }}"
            class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg transition"
        >
            ✏️ Editar
        </a>


    <div class="flex justify-between">
        <a
            href="{{ route('productos.index') }}"
            class="text-gray-400 hover:underline"
        >
            Volver
        </a>



    </div>

</div>

@endsection
