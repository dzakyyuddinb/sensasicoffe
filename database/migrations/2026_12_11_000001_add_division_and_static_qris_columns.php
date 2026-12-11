<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Divisi akun: food (Makanan), drink (Minuman), all (Super Admin / akun lama)
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'division')) {
                $table->enum('division', ['food', 'drink', 'all'])->default('all')->after('role');
            }
        });

        // QRIS statis GoPay Merchant: bukti bayar opsional & waktu customer menekan "Saya Sudah Bayar"
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'payment_proof')) {
                $table->string('payment_proof')->nullable();
            }
            if (!Schema::hasColumn('orders', 'payment_submitted_at')) {
                $table->timestamp('payment_submitted_at')->nullable();
            }
            if (!Schema::hasColumn('orders', 'paid_confirmed_by')) {
                $table->unsignedBigInteger('paid_confirmed_by')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'division')) {
                $table->dropColumn('division');
            }
        });

        Schema::table('orders', function (Blueprint $table) {
            foreach (['payment_proof', 'payment_submitted_at', 'paid_confirmed_by'] as $col) {
                if (Schema::hasColumn('orders', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
