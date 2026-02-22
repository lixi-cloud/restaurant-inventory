<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ingredient extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'unit', 'current_stock', 
        'minimum_stock', 'unit_price'
    ];

    protected $casts = [
        'current_stock' => 'decimal:2',
        'minimum_stock' => 'decimal:2',
        'unit_price' => 'decimal:2'
    ];

    public function recipes()
    {
        return $this->hasMany(Recipe::class);
    }

    public function menuItems()
    {
        return $this->belongsToMany(MenuItem::class, 'recipes')
                    ->withPivot('quantity_required')
                    ->withTimestamps();
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function isLowStock()
    {
        return $this->current_stock <= $this->minimum_stock;
    }

    public function addStock($quantity, $reason, $userId)
    {
        return \DB::transaction(function () use ($quantity, $reason, $userId) {
            $stockBefore = $this->current_stock;
            $this->current_stock += $quantity;
            $this->save();

            return $this->stockMovements()->create([
                'quantity' => $quantity,
                'type' => 'manual_add',
                'reason' => $reason,
                'stock_before' => $stockBefore,
                'stock_after' => $this->current_stock,
                'created_by' => $userId
            ]);
        });
    }

    public function deductStock($quantity, $reason, $orderId, $userId)
    {
        if ($this->current_stock < $quantity) {
            throw new \Exception("Insufficient stock for {$this->name}");
        }

        return \DB::transaction(function () use ($quantity, $reason, $orderId, $userId) {
            $stockBefore = $this->current_stock;
            $this->current_stock -= $quantity;
            $this->save();

            return $this->stockMovements()->create([
                'quantity' => $quantity,
                'type' => 'deduction',
                'reason' => $reason,
                'order_id' => $orderId,
                'stock_before' => $stockBefore,
                'stock_after' => $this->current_stock,
                'created_by' => $userId
            ]);
        });
    }
}