<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = [
        'category', 'amount', 'description', 'date', 'payment_method', 'receipt_image'
    ];
    
    protected $casts = [
        'amount' => 'decimal:2',
        'date' => 'date'
    ];
    
    public function getProfitLossReport($startDate, $endDate)
    {
        $revenue = Order::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'delivered')
            ->sum('total_amount');
            
        $foodCost = StockMovement::whereBetween('created_at', [$startDate, $endDate])
            ->where('type', 'deduction')
            ->join('ingredients', 'stock_movements.ingredient_id', '=', 'ingredients.id')
            ->select(DB::raw('SUM(stock_movements.quantity * ingredients.unit_price) as total_cost'))
            ->first()
            ->total_cost ?? 0;
            
        $expenses = $this->whereBetween('date', [$startDate, $endDate])->sum('amount');
        
        $grossProfit = $revenue - $foodCost;
        $netProfit = $grossProfit - $expenses;
        
        return [
            'revenue' => $revenue,
            'food_cost' => $foodCost,
            'expenses' => $expenses,
            'gross_profit' => $grossProfit,
            'net_profit' => $netProfit,
            'profit_margin' => $revenue > 0 ? ($netProfit / $revenue) * 100 : 0
        ];
    }
}