<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // PPN yang berlaku saat pesanan dibuat
            $table->decimal('tax_rate', 5, 2)->default(10)->after('tax');
            $table->boolean('tax_enabled')->default(true)->after('tax_rate');
            // Waktu pesanan masuk ke kasir (tunai: saat dibuat, QRIS/Transfer: saat lunas)
            $table->timestamp('queued_at')->nullable()->after('paid_at');
            // Token acak untuk tautan struk
            $table->string('receipt_token', 64)->nullable()->unique()->after('order_code');
        });

        // Data lama: pesanan tunai atau yang sudah lunas dianggap sudah masuk kasir
        DB::table('orders')
            ->where(fn ($q) => $q->where('payment_method', 'cash')->orWhere('payment_status', 'paid'))
            ->update(['queued_at' => DB::raw('created_at')]);

        foreach (DB::table('orders')->whereNull('receipt_token')->pluck('id') as $id) {
            DB::table('orders')->where('id', $id)->update(['receipt_token' => Str::random(40)]);
        }
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['receipt_token']);
            $table->dropColumn(['tax_rate', 'tax_enabled', 'queued_at', 'receipt_token']);
        });
    }
};
