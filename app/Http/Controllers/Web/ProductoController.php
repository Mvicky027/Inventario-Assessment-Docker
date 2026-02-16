<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index () {
        $productos = Product::paginate(5);

    return view('products.posts.index', compact('productos'));
    }

    public function create () {
        return view ('products.posts.create');
    }

    public function show($id)
    {

        $producto = Product::findOrFail($id);
        return view('products.posts.show', compact('producto'));
    }

    public function Store(Request $request){

        $validated = $request->validate([
        'nombre' => 'required|string|max:255',
        'precio' => 'required|numeric|min:0',
        'stock' => 'required|integer|min:0',
        'descripcion' => 'nullable|string',
    ]);

        Product::create($validated);
        return redirect()
            ->route('productos.index')
            ->with('success', 'Producto creado correctamente.');
    }

    public function edit($id) {
        $producto = Product::find($id);
        return view('products.posts.edit', compact('producto'));
    }

    public function update(Request $request, $id) {
        return "Este metodo va a actualizar el producto";
    }

    public function destroy($id) {
        $producto = Product::findOrFail($id);
        $producto->delete();
        return redirect()->route('productos.index')->with('success', 'Producto eliminado correctamente.');
    }


}


