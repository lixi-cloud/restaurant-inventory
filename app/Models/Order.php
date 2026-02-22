<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number', 'user_id', 'status', 
        'total_amount', 'notes'
    ];

    protected $casts = [
        'total_amount' => 'decimal:2'
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($order) {
            $order->order_number = 'ORD-' . strtoupper(uniqid());
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function canBeDelivered()
    {
        foreach ($this->items as $item) {
            foreach ($item->menuItem->ingredients as $ingredient) {
                $requiredQuantity = $ingredient->pivot->quantity_required * $item->quantity;
                if ($ingredient->current_stock < $requiredQuantity) {
                    return false;
                }
            }
        }
        return true;
    }

    public function markAsDelivered()
    {
        if ($this->status === 'delivered') {
            throw new \Exception('Order already delivered');
        }

        if (!$this->canBeDelivered()) {
            throw new \Exception('Insufficient stock to deliver this order');
        }

        return \DB::transaction(function () {
            $this->status = 'delivered';
            $this->save();

            foreach ($this->items as $item) {
                foreach ($item->menuItem->ingredients as $ingredient) {
                    $requiredQuantity = $ingredient->pivot->quantity_required * $item->quantity;
                    
                    $ingredient->deductStock(
                        $requiredQuantity,
                        "Order #{$this->order_number} delivered",
                        $this->id,
                        auth()->id()
                    );
                }
            }

            return true;
        });
    }
}