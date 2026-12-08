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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code', 32)->unique();
            $table->string('public_token', 64)->unique();
            $table->foreignId('restaurant_table_id')->constrained('restaurant_tables')->restrictOnDelete();
            $table->string('customer_note', 255)->nullable();
            $table->string('payment_method', 20)->nullable();
            $table->string('payment_status', 24)->default('unselected');
            $table->string('kitchen_status', 24)->default('awaiting_payment');
            $table->unsignedInteger('total_amount');
            $table->timestamp('ordered_at');
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->foreignId('confirmed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('cooking_started_at')->nullable();
            $table->timestamp('ready_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['payment_status', 'paid_at']);
            $table->index(['kitchen_status', 'paid_at']);
            $table->index(['restaurant_table_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
