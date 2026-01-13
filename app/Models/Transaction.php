<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    // Pastikan nama tabel benar (biasanya otomatis, tapi kita bisa paksa)
    protected $table = 'transactions';

    // Kolom yang boleh diisi
    protected $fillable = [
        'invoice_code', 
        'grand_total'
    ];

    // Relasi ke Detail
    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }
}