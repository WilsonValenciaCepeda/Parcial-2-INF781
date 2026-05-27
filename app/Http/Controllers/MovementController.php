<?php

namespace App\Http\Controllers;

use App\Models\Movement;
use App\Models\Product;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;

class MovementController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('auth'),
            new Middleware('permission:registrar movimiento', only: ['create', 'store']),
            new Middleware('permission:aprobar movimiento', only: ['approve']),
        ];
    }

    public function index()
    {
        $movements = Movement::with(['product', 'creator', 'approver', 'warehouse'])->orderBy('id', 'desc')->paginate(15);
        return view('movements.index', compact('movements'));
    }

    public function create()
    {
        $products = Product::all();
        $warehouses = Warehouse::all();
        return view('movements.create', compact('products', 'warehouses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:entry,exit',
            'quantity' => 'required|integer|min:1',
            'reason' => 'nullable|string|max:500',
            'warehouse_id' => 'required|exists:warehouses,id',
        ]);

        $product = Product::find($validated['product_id']);

        if ($validated['type'] === 'exit' && $product->stock < $validated['quantity']) {
            return back()->with('error', 'Stock insuficiente. Stock actual: ' . $product->stock);
        }

        $movement = Movement::create([
            'product_id' => $validated['product_id'],
            'type' => $validated['type'],
            'quantity' => $validated['quantity'],
            'reason' => $validated['reason'],
            'warehouse_id' => $validated['warehouse_id'],
            'created_by' => auth()->id(),
            'status' => auth()->user()->can('aprobar movimiento') ? 'approved' : 'pending',
        ]);

        if ($movement->status === 'approved') {
            if ($movement->type === 'entry') {
                $product->stock += $movement->quantity;
            } else {
                $product->stock -= $movement->quantity;
            }
            $product->save();
        }

        return redirect()->route('movements.index')
            ->with('success', 'Movimiento registrado exitosamente.');
    }

    public function approve(Movement $movement)
    {
        if ($movement->status !== 'pending') {
            return back()->with('error', 'Este movimiento ya fue procesado.');
        }

        $movement->status = 'approved';
        $movement->approved_by = auth()->id();
        $movement->save();

        $product = $movement->product;
        if ($movement->type === 'entry') {
            $product->stock += $movement->quantity;
        } else {
            $product->stock -= $movement->quantity;
        }
        $product->save();

        return redirect()->route('movements.index')
            ->with('success', 'Movimiento aprobado exitosamente.');
    }
}