<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\MenuItem;
use App\Models\Ingredient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user', 'items.menuItem'])
            ->latest()
            ->paginate(10);
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $menuItems = MenuItem::with('ingredients')
            ->where('is_available', true)
            ->get();
        return view('orders.create', compact('menuItems'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.menu_item_id' => 'required|exists:menu_items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string'
        ]);

        try {
            DB::beginTransaction();

            $totalAmount = 0;
            $orderItems = [];

            foreach ($request->items as $item) {
                $menuItem = MenuItem::findOrFail($item['menu_item_id']);
                
                if (!$menuItem->is_available) {
                    throw new \Exception("{$menuItem->name} is not available.");
                }

                $subtotal = $menuItem->price * $item['quantity'];
                $totalAmount += $subtotal;

                $orderItems[] = [
                    'menu_item_id' => $menuItem->id,
                    'quantity' => $item['quantity'],
                    'price' => $menuItem->price,
                    'subtotal' => $subtotal
                ];
            }

            $order = Order::create([
                'user_id' => auth()->id(),
                'status' => 'pending',
                'total_amount' => $totalAmount,
                'notes' => $request->notes
            ]);

            foreach ($orderItems as $item) {
                $order->items()->create($item);
            }

            DB::commit();

            return redirect()->route('orders.show', $order)
                ->with('success', 'Order created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.menuItem.category', 'stockMovements.ingredient']);
        return view('orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,preparing,delivered,cancelled'
        ]);

        try {
            if ($request->status === 'delivered') {
                $order->markAsDelivered();
                $message = 'Order delivered and stock deducted successfully.';
            } else {
                $order->update(['status' => $request->status]);
                $message = 'Order status updated successfully.';
            }

            return redirect()->route('orders.show', $order)
                ->with('success', $message);
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function checkAvailability(Request $request)
    {
        $items = $request->items;
        $unavailableItems = [];

        foreach ($items as $item) {
            $menuItem = MenuItem::with('ingredients')->find($item['menu_item_id']);
            
            foreach ($menuItem->ingredients as $ingredient) {
                $requiredQuantity = $ingredient->pivot->quantity_required * $item['quantity'];
                
                if ($ingredient->current_stock < $requiredQuantity) {
                    $unavailableItems[] = [
                        'menu_item' => $menuItem->name,
                        'ingredient' => $ingredient->name,
                        'required' => $requiredQuantity,
                        'available' => $ingredient->current_stock
                    ];
                }
            }
        }

        return response()->json([
            'available' => empty($unavailableItems),
            'unavailable_items' => $unavailableItems
        ]);
    }
}