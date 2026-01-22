<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product; // Importamos el Modelo real
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        // Traemos los productos de la DB ordenados por el más reciente
        $products = Product::latest()->get();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        // 1. VALIDACIÓN: Verificamos que los datos sigan las reglas de tu modelo
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'description'    => 'nullable|string',
            'price'          => 'required|numeric|min:0',
            'category'       => 'required|string',
            'stock_quantity' => 'required|integer|min:0',
        ]);

        // 2. GUARDADO: Usamos asignación masiva gracias al $fillable de tu modelo
        Product::create($validated);

        // 3. REDIRECCIÓN: Volvemos al index con un mensaje flash de éxito
        return redirect()->route('products.index')
            ->with('success', 'Producto creado con éxito.');
    }

    public function show($id)
    {
        // Buscamos el producto real por ID
        $product = Product::findOrFail($id);
        return view('products.show', compact('product'));
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }
}
