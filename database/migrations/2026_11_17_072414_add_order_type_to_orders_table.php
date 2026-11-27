<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Pesanan dipisah per jenis agar tiap jenis dibayar ke penerima/QRIS berbeda
            $table->enum('order_type', ['food', 'drink'])->default('food')->after('order_code');
            $table->boolean('stock_deducted')->default(false)->after('order_type');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['order_type', 'stock_deducted']);
        });
    }
};
