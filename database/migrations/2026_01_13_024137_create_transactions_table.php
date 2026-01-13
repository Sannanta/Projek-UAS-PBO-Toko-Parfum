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
        // PERHATIKAN: Disini harus 'transactions', BUKAN 'products'
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_code'); // Kode Nota (misal: INV-001)
            $table->decimal('grand_total', 15, 2); // Total Belanja
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};