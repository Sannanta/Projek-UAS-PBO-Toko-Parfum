<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;         // <--- WAJIB ADA
use App\Models\TransactionDetail;   // <--- WAJIB ADA
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;  // <--- WAJIB ADA

class TransactionController extends Controller
{
    // --- FITUR LAMA (KERANJANG) ---

    // 1. Tampilkan Halaman Kasir
    public function index()
    {
        $products = Product::all();
        $cart = session()->get('cart', []);
        
        $total = 0;
        foreach($cart as $id => $details) {
            $total += $details['price'] * $details['quantity'];
        }

        return view('transactions.index', compact('products', 'cart', 'total'));
    }

    // 2. Tambah ke Keranjang
    public function addToCart($id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->price,
                "image" => $product->image
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Produk masuk keranjang!');
    }

    // 3. Hapus Item
    public function removeCart($id)
    {
        $cart = session()->get('cart');
        if(isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return redirect()->back()->with('success', 'Item dihapus!');
    }
    
    // 4. Reset Keranjang
    public function resetCart()
    {
        session()->forget('cart');
        return redirect()->back()->with('success', 'Keranjang dikosongkan.');
    }

    // 5. Kurangi Qty (Tombol Minus)
    public function decreaseCart($id)
    {
        $cart = session()->get('cart');

        if(isset($cart[$id])) {
            if($cart[$id]['quantity'] > 1) {
                $cart[$id]['quantity']--;
                session()->put('cart', $cart);
            } else {
                unset($cart[$id]);
                session()->put('cart', $cart);
            }
        }
        return redirect()->back()->with('success', 'Jumlah dikurangi!');
    }

    // --- FITUR BARU (PEMBAYARAN) ---

    // 6. CHECKOUT / PROSES PEMBAYARAN
    public function checkout()
    {
        $cart = session()->get('cart');
        
        // Cek keranjang kosong
        if(!$cart || count($cart) <= 0) {
            return redirect()->back()->with('error', 'Keranjang belanja kosong!');
        }

        try {
            DB::beginTransaction(); // Mulai transaksi database

            // Hitung Total
            $total = 0;
            foreach($cart as $details) {
                $total += $details['price'] * $details['quantity'];
            }

            // Simpan Transaksi Utama
            $transaction = Transaction::create([
                'invoice_code' => 'INV-' . time(),
                'grand_total' => $total
            ]);

            // Loop setiap item di keranjang
            foreach($cart as $id => $details) {
                // Simpan Detail Barang
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $id,
                    'quantity' => $details['quantity'],
                    'price' => $details['price']
                ]);

                // Kurangi Stok Produk
                $product = Product::find($id);
                if($product) {
                    if($product->stock < $details['quantity']) {
                        DB::rollback(); // Batalkan jika stok kurang
                        return redirect()->back()->with('error', 'Stok barang ' . $product->name . ' tidak mencukupi!');
                    }
                    $product->decrement('stock', $details['quantity']);
                }
            }

            DB::commit(); // Simpan permanen

            // Kosongkan Keranjang
            session()->forget('cart');

            // --- BAGIAN INI SUDAH DIUBAH ---
            // Redirect kembali ke halaman Kasir (index), bukan ke History
            return redirect()->route('transactions.index')->with('success', 'Pembayaran Berhasil! Data sudah masuk ke Riwayat.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // 7. Lihat Riwayat
    public function history()
    {
        $transactions = Transaction::with('details')->latest()->get();
        return view('transactions.history', compact('transactions'));
    }

    // 8. Cetak Nota
    public function print($id)
    {
        $transaction = Transaction::with('details.product')->findOrFail($id);
        return view('transactions.print', compact('transaction'));
    }

    // 9. Hapus Riwayat Transaksi
    public function destroy($id)
    {
        $transaction = Transaction::findOrFail($id);
        $transaction->delete();
        return redirect()->back()->with('success', 'Riwayat transaksi berhasil dihapus!');
    }
}