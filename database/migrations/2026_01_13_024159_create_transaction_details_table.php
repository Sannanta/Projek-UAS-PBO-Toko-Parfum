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
        Schema::create('transaction_details', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke Tabel Transaksi Utama (Induk)
            $table->foreignId('transaction_id')->constrained('transactions')->onDelete('cascade');
            
            // Relasi ke Tabel Produk
            $table->foreignId('product_id')->constrained('products');
            
            // Data Belanja
            $table->integer('quantity');
            $table->decimal('price', 15, 2);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_details');
    }
};