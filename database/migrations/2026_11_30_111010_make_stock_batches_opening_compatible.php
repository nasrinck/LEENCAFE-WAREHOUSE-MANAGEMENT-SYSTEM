<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Remove existing foreign key constraints
        Schema::table('stock_batches', function (Blueprint $table) {
            $table->dropForeign(['stock_in_id']);
            $table->dropForeign(['supplier_id']);
        });

        // Make Stock In and Supplier optional
        Schema::table('stock_batches', function (Blueprint $table) {
            $table->unsignedBigInteger('stock_in_id')->nullable()->change();
            $table->unsignedBigInteger('supplier_id')->nullable()->change();
        });

        // Re-create foreign key constraints
        Schema::table('stock_batches', function (Blueprint $table) {
            $table->foreign('stock_in_id')
                ->references('id')
                ->on('stock_ins')
                ->restrictOnDelete();

            $table->foreign('supplier_id')
                ->references('id')
                ->on('suppliers')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        // Remove foreign key constraints
        Schema::table('stock_batches', function (Blueprint $table) {
            $table->dropForeign(['stock_in_id']);
            $table->dropForeign(['supplier_id']);
        });

        // Restore the original required fields
        Schema::table('stock_batches', function (Blueprint $table) {
            $table->unsignedBigInteger('stock_in_id')->nullable(false)->change();
            $table->unsignedBigInteger('supplier_id')->nullable(false)->change();
        });

        // Restore foreign key constraints
        Schema::table('stock_batches', function (Blueprint $table) {
            $table->foreign('stock_in_id')
                ->references('id')
                ->on('stock_ins')
                ->restrictOnDelete();

            $table->foreign('supplier_id')
                ->references('id')
                ->on('suppliers')
                ->restrictOnDelete();
        });
    }
};