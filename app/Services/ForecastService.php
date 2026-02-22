<?php

namespace App\Services;

use App\Models\OrderItem;
use App\Models\Ingredient;
use Carbon\Carbon;

class ForecastService
{
    public function predictStockNeeds($daysAhead = 7)
    {
        $predictions = [];
        
        // Get historical data (last 30 days)
        $historicalData = OrderItem::with('menuItem.ingredients')
            ->whereHas('order', function($q) {
                $q->where('status', 'delivered')
                  ->where('created_at', '>=', Carbon::now()->subDays(30));
            })
            ->get();
        
        // Calculate average daily usage per ingredient
        $ingredients = Ingredient::all();
        
        foreach ($ingredients as $ingredient) {
            $totalUsed = 0;
            $daysCount = 0;
            
            foreach ($historicalData as $order) {
                foreach ($order->menuItem->ingredients as $recipeIngredient) {
                    if ($recipeIngredient->id == $ingredient->id) {
                        $totalUsed += $recipeIngredient->pivot->quantity_required * $order->quantity;
                        $daysCount++;
                    }
                }
            }
            
            $avgDailyUsage = $daysCount > 0 ? $totalUsed / 30 : 0;
            
            // Predict future needs
            $predictedNeeded = $avgDailyUsage * $daysAhead;
            $currentStock = $ingredient->current_stock;
            
            $predictions[$ingredient->name] = [
                'current_stock' => $currentStock,
                'avg_daily_usage' => round($avgDailyUsage, 2),
                'predicted_needed' => round($predictedNeeded, 2),
                'days_remaining' => $avgDailyUsage > 0 ? round($currentStock / $avgDailyUsage, 1) : 'N/A',
                'should_order' => $currentStock < $predictedNeeded,
                'order_suggestion' => $currentStock < $predictedNeeded ? 
                    round($predictedNeeded - $currentStock, 2) : 0
            ];
        }
        
        return $predictions;
    }
}