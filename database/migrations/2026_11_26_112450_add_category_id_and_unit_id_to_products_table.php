<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('category_id')
                ->nullable()
                ->constrained('categories')
                ->restrictOnDelete();

            $table->foreignId('unit_id')
                ->nullable()
                ->constrained('units')
                ->restrictOnDelete();
        });

        // Preserve existing product categories.
        $categories = DB::table('products')
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category');

        foreach ($categories as $name) {
            $name = trim($name);

            if ($name === '') {
                continue;
            }

            $categoryId = DB::table('categories')
                ->where('category_name', $name)
                ->value('id');

            if (!$categoryId) {
                $categoryId = DB::table('categories')->insertGetId([
                    'category_name' => $name,
                    'status' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('products')
                ->where('category', $name)
                ->update(['category_id' => $categoryId]);
        }

        // Preserve existing product units.
        $units = DB::table('products')
            ->whereNotNull('unit')
            ->distinct()
            ->pluck('unit');

        foreach ($units as $name) {
            $name = trim($name);

            if ($name === '') {
                continue;
            }

            $unitId = DB::table('units')
                ->where('unit_name', $name)
                ->value('id');

            if (!$unitId) {
                $unitId = DB::table('units')->insertGetId([
                    'unit_name' => $name,
                    'status' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('products')
                ->where('unit', $name)
                ->update(['unit_id' => $unitId]);
        }
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropConstrainedForeignId('category_id');
            $table->dropConstrainedForeignId('unit_id');
        });
    }
};