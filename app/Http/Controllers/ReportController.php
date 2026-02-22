<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Ingredient;
use App\Models\MenuItem;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function daily(Request $request)
    {
        $date = $request->get('date', Carbon::today());
        
        if (is_string($date)) {
            $date = Carbon::parse($date);
        }

        // Daily Sales Report
        $orders = Order::with(['items.menuItem', 'user'])
            ->whereDate('created_at', $date)
            ->where('status', 'delivered')
            ->get();

        $totalRevenue = $orders->sum('total_amount');
        $totalOrders = $orders->count();
        $averageOrderValue = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;

        // Popular Items
        $popularItems = DB::table('order_items')
            ->join('menu_items', 'order_items.menu_item_id', '=', 'menu_items.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereDate('orders.created_at', $date)
            ->where('orders.status', 'delivered')
            ->select(
                'menu_items.name',
                DB::raw('SUM(order_items.quantity) as total_quantity'),
                DB::raw('SUM(order_items.subtotal) as total_revenue')
            )
            ->groupBy('menu_items.id', 'menu_items.name')
            ->orderBy('total_quantity', 'desc')
            ->limit(5)
            ->get();

        // Ingredient Usage
        $ingredientUsage = DB::table('stock_movements')
            ->join('ingredients', 'stock_movements.ingredient_id', '=', 'ingredients.id')
            ->whereDate('stock_movements.created_at', $date)
            ->where('stock_movements.type', 'deduction')
            ->select(
                'ingredients.name',
                'ingredients.unit',
                DB::raw('SUM(stock_movements.quantity) as total_used'),
                DB::raw('COUNT(DISTINCT stock_movements.order_id) as times_used')
            )
            ->groupBy('ingredients.id', 'ingredients.name', 'ingredients.unit')
            ->orderBy('total_used', 'desc')
            ->get();

        return view('reports.daily', compact(
            'date',
            'orders',
            'totalRevenue',
            'totalOrders',
            'averageOrderValue',
            'popularItems',
            'ingredientUsage'
        ));
    }

    public function monthly(Request $request)
    {
        $month = $request->get('month', Carbon::now()->format('Y-m'));
        $carbonMonth = Carbon::parse($month . '-01');

        // Monthly Sales Report
        $dailyStats = Order::where('status', 'delivered')
            ->whereYear('created_at', $carbonMonth->year)
            ->whereMonth('created_at', $carbonMonth->month)
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as total_orders'),
                DB::raw('SUM(total_amount) as total_revenue')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $monthlyTotal = $dailyStats->sum('total_revenue');
        $monthlyOrders = $dailyStats->sum('total_orders');
        $averageDaily = $dailyStats->avg('total_revenue') ?? 0;

        // Category Performance
        $categoryPerformance = DB::table('order_items')
            ->join('menu_items', 'order_items.menu_item_id', '=', 'menu_items.id')
            ->join('categories', 'menu_items.category_id', '=', 'categories.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereYear('orders.created_at', $carbonMonth->year)
            ->whereMonth('orders.created_at', $carbonMonth->month)
            ->where('orders.status', 'delivered')
            ->select(
                'categories.name as category',
                DB::raw('COUNT(DISTINCT orders.id) as order_count'),
                DB::raw('SUM(order_items.quantity) as items_sold'),
                DB::raw('SUM(order_items.subtotal) as revenue')
            )
            ->groupBy('categories.id', 'categories.name')
            ->orderBy('revenue', 'desc')
            ->get();

        // Top 10 Items
        $topItems = DB::table('order_items')
            ->join('menu_items', 'order_items.menu_item_id', '=', 'menu_items.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereYear('orders.created_at', $carbonMonth->year)
            ->whereMonth('orders.created_at', $carbonMonth->month)
            ->where('orders.status', 'delivered')
            ->select(
                'menu_items.name',
                DB::raw('SUM(order_items.quantity) as quantity_sold'),
                DB::raw('SUM(order_items.subtotal) as revenue')
            )
            ->groupBy('menu_items.id', 'menu_items.name')
            ->orderBy('quantity_sold', 'desc')
            ->limit(10)
            ->get();

        return view('reports.monthly', compact(
            'carbonMonth',
            'dailyStats',
            'monthlyTotal',
            'monthlyOrders',
            'averageDaily',
            'categoryPerformance',
            'topItems'
        ));
    }

    public function stock(Request $request)
    {
        // Stock Report
        $ingredients = Ingredient::with('stockMovements')
            ->orderBy('current_stock', 'asc')
            ->get();

        $lowStock = $ingredients->filter(function($ingredient) {
            return $ingredient->isLowStock();
        });

        $totalStockValue = $ingredients->sum(function($ingredient) {
            return $ingredient->current_stock * ($ingredient->unit_price ?? 0);
        });

        // Stock Movement Summary
        $movements = StockMovement::with(['ingredient', 'creator'])
            ->latest()
            ->limit(50)
            ->get();

        return view('reports.stock', compact(
            'ingredients',
            'lowStock',
            'totalStockValue',
            'movements'
        ));
    }

    public function profitLoss(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth());
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth());

        if (is_string($startDate)) $startDate = Carbon::parse($startDate);
        if (is_string($endDate)) $endDate = Carbon::parse($endDate);

        // Revenue
        $revenue = Order::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'delivered')
            ->sum('total_amount');

        // Food Cost
        $foodCost = DB::table('stock_movements')
            ->join('ingredients', 'stock_movements.ingredient_id', '=', 'ingredients.id')
            ->whereBetween('stock_movements.created_at', [$startDate, $endDate])
            ->where('stock_movements.type', 'deduction')
            ->select(DB::raw('SUM(stock_movements.quantity * ingredients.unit_price) as total_cost'))
            ->first()
            ->total_cost ?? 0;

        // Expenses (if you have expenses table)
        $expenses = DB::table('expenses')
            ->whereBetween('date', [$startDate, $endDate])
            ->sum('amount') ?? 0;

        $grossProfit = $revenue - $foodCost;
        $netProfit = $grossProfit - $expenses;
        $profitMargin = $revenue > 0 ? ($netProfit / $revenue) * 100 : 0;

        return view('reports.profit-loss', compact(
            'startDate',
            'endDate',
            'revenue',
            'foodCost',
            'expenses',
            'grossProfit',
            'netProfit',
            'profitMargin'
        ));
    }
}