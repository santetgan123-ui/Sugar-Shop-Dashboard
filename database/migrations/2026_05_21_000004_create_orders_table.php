<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 50)->unique();
            $table->string('customer_name');
            $table->string('customer_phone', 20);
            $table->string('customer_email');
            $table->json('shipping_address')->comment('alamat lengkap, kota, kode pos');
            $table->string('shipping_city');
            $table->decimal('shipping_cost', 15, 2)->default(0);
            $table->integer('weight_total')->comment('total berat dalam gram');
            $table->decimal('subtotal', 15, 2);
            $table->decimal('discount', 15, 2)->default(0);
            $table->decimal('total_amount', 15, 2);
            $table->enum('payment_method', ['midtrans', 'bank_transfer']);
            $table->enum('payment_status', ['pending', 'paid', 'failed'])->default('pending');
            $table->string('payment_proof')->nullable()->comment('bukti transfer');
            $table->string('midtrans_transaction_id')->nullable();
            $table->string('midtrans_payment_type', 50)->nullable();
            $table->enum('order_status', ['pending', 'paid', 'processing', 'shipped', 'completed', 'cancelled'])->default('pending');
            $table->json('status_timeline')->nullable()->comment('array timeline status');
            $table->text('notes')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
