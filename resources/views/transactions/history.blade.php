@extends('layouts.admin')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Riwayat Transaksi</h6>
    </div>
    <div class="card-body">
        
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>No. Nota</th>
                        <th>Total Belanja</th>
                        <th style="width: 200px;">Aksi</th> </tr>
                </thead>
                <tbody>
                    @foreach($transactions as $data)
                    <tr>
                        <td>{{ $data->created_at->format('d M Y H:i') }}</td>
                        <td>{{ $data->invoice_code }}</td>
                        <td>Rp {{ number_format($data->grand_total) }}</td>
                        <td>
                            <a href="{{ route('transactions.print', $data->id) }}" target="_blank" class="btn btn-info btn-sm">
                                <i class="fas fa-print"></i> Cetak
                            </a>

                            <form action="{{ route('transactions.destroy', $data->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus riwayat ini? Data tidak bisa dikembalikan.')">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection