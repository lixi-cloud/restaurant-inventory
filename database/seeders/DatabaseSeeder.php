<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Ingredient;
use App\Models\MenuItem;
use App\Models\Recipe;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        // Create manager user
        User::create([
            'name' => 'Manager User',
            'email' => 'manager@example.com',
            'password' => Hash::make('password'),
            'role' => 'manager'
        ]);

        // Create categories
        $categories = [
            ['name' => 'Main Course', 'description' => 'Main dishes'],
            ['name' => 'Drinks', 'description' => 'Beverages and drinks'],
            ['name' => 'Desserts', 'description' => 'Sweet dishes'],
            ['name' => 'Appetizers', 'description' => 'Starters and appetizers'],
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
                'slug' => \Str::slug($category['name']),
                'description' => $category['description']
            ]);
        }

        // Create ingredients
        $ingredients = [
            ['name' => 'Tomato', 'unit' => 'kg', 'current_stock' => 50, 'minimum_stock' => 10, 'unit_price' => 2.50],
            ['name' => 'Cheese', 'unit' => 'kg', 'current_stock' => 30, 'minimum_stock' => 5, 'unit_price' => 8.00],
            ['name' => 'Chicken', 'unit' => 'kg', 'current_stock' => 40, 'minimum_stock' => 8, 'unit_price' => 6.50],
            ['name' => 'Lettuce', 'unit' => 'piece', 'current_stock' => 100, 'minimum_stock' => 20, 'unit_price' => 1.00],
            ['name' => 'Bread', 'unit' => 'piece', 'current_stock' => 200, 'minimum_stock' => 50, 'unit_price' => 0.50],
            ['name' => 'Flour', 'unit' => 'kg', 'current_stock' => 100, 'minimum_stock' => 20, 'unit_price' => 1.20],
        ];

        foreach ($ingredients as $ingredient) {
            Ingredient::create($ingredient);
        }

        // Create menu items with recipes
        $menuItems = [
            [
                'name' => 'Margherita Pizza',
                'category' => 'Main Course',
                'price' => 12.99,
                'description' => 'Classic pizza with tomato sauce and mozzarella',
                'recipe' => [
                    'Tomato' => 0.2, // 200g
                    'Cheese' => 0.15, // 150g
                    'Flour' => 0.3, // 300g
                ]
            ],
            [
                'name' => 'Chicken Burger',
                'category' => 'Main Course',
                'price' => 8.99,
                'description' => 'Grilled chicken burger with lettuce and cheese',
                'recipe' => [
                    'Chicken' => 0.15, // 150g
                    'Lettuce' => 1, // 1 piece
                    'Cheese' => 0.03, // 30g
                    'Bread' => 2, // 2 pieces
                ]
            ],
            [
                'name' => 'Caesar Salad',
                'category' => 'Appetizers',
                'price' => 7.99,
                'description' => 'Fresh Caesar salad with chicken',
                'recipe' => [
                    'Lettuce' => 2, // 2 pieces
                    'Chicken' => 0.1, // 100g
                    'Cheese' => 0.03, // 30g
                ]
            ],
        ];

        foreach ($menuItems as $item) {
            $category = Category::where('name', $item['category'])->first();
            
            $menuItem = MenuItem::create([
                'name' => $item['name'],
                'slug' => \Str::slug($item['name']),
                'category_id' => $category->id,
                'price' => $item['price'],
                'description' => $item['description'],
                'is_available' => true
            ]);

            foreach ($item['recipe'] as $ingredientName => $quantity) {
                $ingredient = Ingredient::where('name', $ingredientName)->first();
                
                Recipe::create([
                    'menu_item_id' => $menuItem->id,
                    'ingredient_id' => $ingredient->id,
                    'quantity_required' => $quantity
                ]);
            }
        }
    }
}