<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', 'name', 'slug', 'description', 
        'price', 'image', 'is_available'
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'price' => 'decimal:2'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function recipes()
    {
        return $this->hasMany(Recipe::class);
    }

    public function ingredients()
    {
        return $this->belongsToMany(Ingredient::class, 'recipes')
                    ->withPivot('quantity_required')
                    ->withTimestamps();
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // ✅ Calculate total food cost based on ingredients
    public function calculateFoodCost()
    {
        $totalCost = 0;

        foreach ($this->ingredients as $ingredient) {
            $cost = $ingredient->unit_price * $ingredient->pivot->quantity_required;
            $totalCost += $cost;
        }

        return $totalCost;
    }

    // ✅ Calculate current profit margin percentage
    public function getProfitMargin()
    {
        $cost = $this->calculateFoodCost();

        if ($cost == 0 || $this->price == 0) {
            return 0;
        }

        return (($this->price - $cost) / $this->price) * 100;
    }

    // ✅ Suggest optimal price based on desired margin
    public function getOptimalPrice($desiredMargin = 30)
    {
        $cost = $this->calculateFoodCost();

        if ($desiredMargin >= 100) {
            return 0; // Prevent division by zero
        }

        return $cost / (1 - ($desiredMargin / 100));
    }
}