<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class, 'created_by');
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isManager()
    {
        return $this->role === 'manager';
    }

    // ✅ Calculate performance metrics for the user
    public function getPerformanceMetrics($startDate, $endDate)
    {
        $ordersProcessed = $this->orders()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();
        
        $totalRevenue = $this->orders()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'delivered')
            ->sum('total_amount');
        
        $avgOrderValue = $ordersProcessed > 0 ? $totalRevenue / $ordersProcessed : 0;
        
        $stockMovements = $this->stockMovements()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();
        
        return [
            'orders_processed' => $ordersProcessed,
            'total_revenue' => $totalRevenue,
            'average_order_value' => $avgOrderValue,
            'stock_movements' => $stockMovements,
            'efficiency_score' => $this->calculateEfficiencyScore($ordersProcessed, $stockMovements)
        ];
    }

    // ✅ Private helper to calculate efficiency score
    private function calculateEfficiencyScore($orders, $stockMovements)
    {
        $baseScore = 100;
        $deduction = ($stockMovements * 0.5) + ($orders * 0.1);
        return max(0, min(100, $baseScore - $deduction));
    }
}