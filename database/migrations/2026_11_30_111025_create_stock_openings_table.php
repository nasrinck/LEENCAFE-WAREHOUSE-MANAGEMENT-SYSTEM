<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_openings', function (Blueprint $table) {

            $table->id();

            $table->date('opening_date');

            $table->foreignId('product_id')
                ->constrained('products')
                ->restrictOnDelete();

            $table->foreignId('stock_batch_id')
                ->constrained('stock_batches')
                ->restrictOnDelete();

            $table->decimal('opening_quantity', 12, 3);

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_openings');
    }
};