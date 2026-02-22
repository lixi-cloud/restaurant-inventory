<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('menu_item_id')->constrained();
            $table->integer('quantity');
            $table->decimal('price', 10, 2);
            $table->decimal('subtotal', 10, 2);
            $table->timestamps();
            
            // Remove this line if it exists:
            // $table->index(['menu_item_id', 'ingredient_id']);
            
            // Add correct index:
            $table->index(['order_id', 'menu_item_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('order_items');
    }
};