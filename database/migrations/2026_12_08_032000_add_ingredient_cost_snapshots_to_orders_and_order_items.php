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
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedInteger('ingredient_cost_total')->nullable()->after('total_amount');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->unsignedInteger('ingredient_cost_total')->nullable()->after('subtotal');
            $table->json('ingredients_snapshot')->nullable()->after('ingredient_cost_total');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn(['ingredient_cost_total', 'ingredients_snapshot']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('ingredient_cost_total');
        });
    }
};
