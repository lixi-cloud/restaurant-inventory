<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'address', 'tax_number',
        'payment_terms', 'lead_time_days', 'minimum_order',
        'rating', 'notes'
    ];
    
    public function ingredients()
    {
        return $this->belongsToMany(Ingredient::class)
                    ->withPivot('price', 'is_preferred')
                    ->withTimestamps();
    }
    
    public function purchaseOrders()
    {
        return $this->hasMany(PurchaseOrder::class);
    }
    
    public function getBestPrice($ingredientId)
    {
        return $this->ingredients()
                    ->where('ingredient_id', $ingredientId)
                    ->value('price');
    }
    
    public function placeOrder($ingredients)
    {
        $order = $this->purchaseOrders()->create([
            'order_number' => 'PO-' . strtoupper(uniqid()),
            'status' => 'pending',
            'order_date' => now(),
            'expected_delivery' => now()->addDays($this->lead_time_days)
        ]);
        
        foreach ($ingredients as $ingredient) {
            $price = $this->getBestPrice($ingredient['id']);
            $order->items()->create([
                'ingredient_id' => $ingredient['id'],
                'quantity' => $ingredient['quantity'],
                'unit_price' => $price,
                'total_price' => $price * $ingredient['quantity']
            ]);
        }
        
        return $order;
    }
}
