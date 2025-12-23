<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('category_product', function (Blueprint $table) {
            if (! Schema::hasColumn('category_product', 'product_id')) {
                $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            }

            if (! Schema::hasColumn('category_product', 'category_id')) {
                $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('category_product', function (Blueprint $table) {
            if (Schema::hasColumn('category_product', 'product_id')) {
                $table->dropForeign([$table->getTable()."_product_id_foreign"] ?? ['product_id']);
                $table->dropColumn('product_id');
            }

            if (Schema::hasColumn('category_product', 'category_id')) {
                $table->dropForeign([$table->getTable()."_category_id_foreign"] ?? ['category_id']);
                $table->dropColumn('category_id');
            }
        });
    }
};
