<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Ingredient;
use App\Models\Order;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;  // <- Add this import
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Cache totals for 5 minutes (300 seconds)
        $totalCategories = Cache::remember('total_categories', 300, fn() => Category::count());
        $totalMenuItems = Cache::remember('total_menu_items', 300, fn() => MenuItem::count());
        $totalIngredients = Cache::remember('total_ingredients', 300, fn() => Ingredient::count());
        $totalOrders = Cache::remember('total_orders', 300, fn() => Order::count());

        // These are more dynamic so no caching here (or you can cache if desired)
        $recentOrders = Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        $lowStockIngredients = Ingredient::whereRaw('current_stock <= minimum_stock')
            ->take(5)
            ->get();

        $recentStockMovements = StockMovement::with(['ingredient', 'creator'])
            ->latest()
            ->take(5)
            ->get();

        $dailyStats = DB::table('orders')
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as total_orders'),
                DB::raw('SUM(total_amount) as total_revenue')
            )
            ->whereDate('created_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->get();

        return view('dashboard.index', compact(
            'totalCategories',
            'totalMenuItems',
            'totalIngredients',
            'totalOrders',
            'recentOrders',
            'lowStockIngredients',
            'recentStockMovements',
            'dailyStats'
        ));
    }

    public function getChartData()
    {
        $monthlyData = Order::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as total_orders'),
            DB::raw('SUM(total_amount) as revenue'),
            DB::raw('AVG(total_amount) as average_order')
        )
        ->whereYear('created_at', date('Y'))
        ->groupBy('month')
        ->orderBy('month')
        ->get();

        // Cache popular items for 1 hour (3600 seconds)
        $popularItems = Cache::remember('popular_items', 3600, function () {
            return MenuItem::withCount('orderItems')
                ->orderBy('order_items_count', 'desc')
                ->take(5)
                ->get();
        });

        $stockHistory = StockMovement::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(CASE WHEN type = "deduction" THEN quantity ELSE 0 END) as total_deducted'),
            DB::raw('SUM(CASE WHEN type = "manual_add" THEN quantity ELSE 0 END) as total_added')
        )
        ->whereDate('created_at', '>=', now()->subDays(30))
        ->groupBy('date')
        ->orderBy('date')
        ->get();

        return response()->json([
            'monthly' => $monthlyData,
            'popular' => $popularItems,
            'stock_history' => $stockHistory
        ]);
    }
}