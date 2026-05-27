<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;

class ProductController extends Controller implements HasMiddleware
{
  
    public static function middleware(): array
    {
        return [
            new Middleware('permission:ver productos', only: ['index', 'show']),
            
            new Middleware('permission:crear productos', only: ['create', 'store']),
            
            new Middleware('permission:editar productos', only: ['edit', 'update']),
            
            new Middleware('permission:eliminar productos', only: ['destroy']),
            
            new Middleware('role_or_permission:supervisor|aprobar movimiento', only: ['restore']),
        ];
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with('warehouse')->paginate(10);
        return view('products.index', compact('products'));
    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $warehouses = \App\Models\Warehouse::all();
        return view('products.create', compact('warehouses'));
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'warehouse_id' => 'required|exists:warehouses,id',
        ]);
        
        Product::create($validated);
        
        return redirect()->route('products.index')
            ->with('success', 'Producto creado exitosamente.');
    }
    
    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }
    
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $warehouses = \App\Models\Warehouse::all();
        return view('products.edit', compact('product', 'warehouses'));
    }
    
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'warehouse_id' => 'required|exists:warehouses,id',
        ]);
        
        $product->update($validated);
        
        return redirect()->route('products.index')
            ->with('success', 'Producto actualizado exitosamente.');
    }
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();
        
        return redirect()->route('products.index')
            ->with('success', 'Producto eliminado exitosamente.');
    }
    

    public function restore($id)
    {
        $product = Product::withTrashed()->findOrFail($id);
        $product->restore();
        
        return redirect()->route('products.index')
            ->with('success', 'Producto restaurado exitosamente.');
    }
}