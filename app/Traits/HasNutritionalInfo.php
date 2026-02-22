<?php

namespace App\Traits;

trait HasNutritionalInfo
{
    public function calculateNutrition($menuItemId, $portions = 1)
    {
        $menuItem = MenuItem::with('ingredients')->find($menuItemId);
        
        $nutrition = [
            'calories' => 0,
            'protein' => 0,
            'carbs' => 0,
            'fat' => 0,
            'fiber' => 0,
            'sugar' => 0,
            'sodium' => 0
        ];
        
        foreach ($menuItem->ingredients as $ingredient) {
            // This would typically come from a nutrition database
            $nutritionData = $this->getNutritionData($ingredient->name);
            
            foreach ($nutrition as $key => $value) {
                $nutrition[$key] += ($nutritionData[$key] ?? 0) * 
                    $ingredient->pivot->quantity_required * $portions;
            }
        }
        
        return $nutrition;
    }
    
    private function getNutritionData($ingredientName)
    {
        // Mock nutrition data - in production, this would come from an API or database
        $nutritionDB = [
            'Tomato' => ['calories' => 18, 'protein' => 0.9, 'carbs' => 3.9, 'fat' => 0.2],
            'Cheese' => ['calories' => 402, 'protein' => 25, 'carbs' => 1.3, 'fat' => 33],
            'Chicken' => ['calories' => 239, 'protein' => 27, 'carbs' => 0, 'fat' => 14],
            'Lettuce' => ['calories' => 15, 'protein' => 1.4, 'carbs' => 2.9, 'fat' => 0.2],
            'Bread' => ['calories' => 265, 'protein' => 9, 'carbs' => 49, 'fat' => 3.2],
        ];
        
        return $nutritionDB[$ingredientName] ?? 
            ['calories' => 0, 'protein' => 0, 'carbs' => 0, 'fat' => 0];
    }
}