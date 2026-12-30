<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quotes', function (Blueprint $table) {
            $table->id();
            foreach (['name', 'company', 'email', 'phone', 'product', 'material', 'size', 'finish', 'province'] as $column) {
                $table->string($column);
            }
            $table->text('message')->nullable();
            $table->unsignedInteger('qty');
            $table->decimal('unit_price', 10, 4);
            $table->decimal('subtotal', 12, 2);
            $table->decimal('shipping', 10, 2);
            $table->decimal('total', 12, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quotes');
    }
};
