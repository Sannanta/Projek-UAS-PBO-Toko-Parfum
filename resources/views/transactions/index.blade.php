@extends('layouts.admin')

@section('content')

{{-- Menampilkan Pesan Sukses/Error --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Berhasil!</strong> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Gagal!</strong> {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

<div class="row">
    
    <div class="col-md-7">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Pilih Produk</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($products as $product)
                    <div class="col-md-4 mb-3">
                        <div class="card h-100">
                            <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/150' }}" class="card-img-top" alt="{{ $product->name }}" style="height: 150px; object-fit: cover;">
                            
                            <div class="card-body p-2 text-center">
                                <h6 class="font-weight-bold text-dark">{{ $product->name }}</h6>
                                <p class="text-primary small mb-2">Rp {{ number_format($product->price) }}</p>
                                <p class="text-xs text-muted">Stok: {{ $product->stock }}</p>
                                
                                <a href="{{ route('transactions.add', $product->id) }}" class="btn btn-sm btn-success btn-block">
                                    <i class="fas fa-plus"></i> Tambah
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Keranjang Belanja</h6>
                <a href="{{ route('transactions.reset') }}" class="btn btn-danger btn-sm">Reset</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-bordered">
                        <thead class="bg-light">
                            <tr>
                                <th>Produk</th>
                                <th width="30%">Qty</th> <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(session('cart'))
                                @foreach(session('cart') as $id => $details)
                                <tr>
                                    <td>{{ $details['name'] }}</td>
                                    
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('transactions.decrease', $id) }}" class="btn btn-secondary text-white btn-sm">
                                                <i class="fas fa-minus"></i>
                                            </a>
                                            
                                            <span class="btn btn-light btn-sm disabled text-dark font-weight-bold">{{ $details['quantity'] }}</span>
                                            
                                            <a href="{{ route('transactions.add', $id) }}" class="btn btn-primary text-white btn-sm">
                                                <i class="fas fa-plus"></i>
                                            </a>
                                        </div>
                                    </td>

                                    <td>Rp {{ number_format($details['price'] * $details['quantity']) }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('transactions.remove', $id) }}" class="text-danger">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Keranjang Kosong</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                <div class="mt-3 text-right">
                    <h5>Total: <span class="font-weight-bold text-success">Rp {{ number_format($total ?? 0) }}</span></h5>
                </div>

                <form action="{{ route('transactions.checkout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-block mt-3" onclick="return confirm('Yakin ingin memproses transaksi ini?')">
                        <i class="fas fa-money-bill-wave"></i> Proses Pembayaran
                    </button>
                </form>

            </div>
        </div>
    </div>

</div>
@endsection