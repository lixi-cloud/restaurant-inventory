<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class IngredientController extends Controller
{
    public function index()
    {
        $ingredients = Ingredient::withCount('menuItems')
            ->latest()
            ->paginate(10);
        return view('ingredients.index', compact('ingredients'));
    }

    public function create()
    {
        return view('ingredients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:ingredients',
            'unit' => 'required|in:kg,gram,piece,liter,ml',
            'current_stock' => 'required|numeric|min:0',
            'minimum_stock' => 'required|numeric|min:0',
            'unit_price' => 'nullable|numeric|min:0'
        ]);

        $ingredient = Ingredient::create($request->all());

        if ($request->current_stock > 0) {
            $ingredient->stockMovements()->create([
                'quantity' => $request->current_stock,
                'type' => 'manual_add',
                'reason' => 'Initial stock',
                'stock_before' => 0,
                'stock_after' => $request->current_stock,
                'created_by' => auth()->id()
            ]);
        }

        return redirect()->route('ingredients.index')
            ->with('success', 'Ingredient created successfully.');
    }

    public function edit(Ingredient $ingredient)
    {
        return view('ingredients.edit', compact('ingredient'));
    }

    public function update(Request $request, Ingredient $ingredient)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:ingredients,name,' . $ingredient->id,
            'unit' => 'required|in:kg,gram,piece,liter,ml',
            'minimum_stock' => 'required|numeric|min:0',
            'unit_price' => 'nullable|numeric|min:0'
        ]);

        $ingredient->update($request->only('name', 'unit', 'minimum_stock', 'unit_price'));

        return redirect()->route('ingredients.index')
            ->with('success', 'Ingredient updated successfully.');
    }

    public function destroy(Ingredient $ingredient)
    {
        if ($ingredient->menuItems()->count() > 0) {
            return back()->with('error', 'Cannot delete ingredient used in menu items.');
        }

        $ingredient->delete();

        return redirect()->route('ingredients.index')
            ->with('success', 'Ingredient deleted successfully.');
    }

    public function addStock(Request $request, Ingredient $ingredient)
    {
        $request->validate([
            'quantity' => 'required|numeric|min:0.01',
            'reason' => 'required|string|max:255'
        ]);

        try {
            $ingredient->addStock(
                $request->quantity,
                $request->reason,
                auth()->id()
            );

            return redirect()->route('ingredients.index')
                ->with('success', 'Stock added successfully.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}