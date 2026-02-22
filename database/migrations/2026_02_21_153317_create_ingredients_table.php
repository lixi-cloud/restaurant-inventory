<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('ingredients', function (Blueprint $table) {
            $table->id(); // primary key, column name: id
            $table->string('name');
            $table->enum('unit', ['kg', 'gram', 'piece', 'liter', 'ml']);
            $table->decimal('current_stock', 10, 2)->default(0);
            $table->decimal('minimum_stock', 10, 2)->default(0);
            $table->decimal('unit_price', 10, 2)->nullable();
            $table->timestamps();

            // Add index on id and unit (or name, depending on your needs)
            $table->index(['id', 'unit']); // corrected columns
        });
    }

    public function down()
    {
        Schema::dropIfExists('ingredients');
    }
};