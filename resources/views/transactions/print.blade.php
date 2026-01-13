<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Nota - {{ $transaction->invoice_code }}</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace; /* Font struk */
            font-size: 14px;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h2 { margin: 0; }
        .details {
            margin-bottom: 10px;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        .item-row td {
            padding: 5px 0;
        }
        .total-row {
            border-top: 1px dashed #000;
            font-weight: bold;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
        }
        
        /* Agar tombol print hilang saat dicetak */
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()"> <button class="no-print" onclick="window.print()" style="margin-bottom: 20px;">Cetak Lagi</button>

    <div class="header">
        <h2>TOKO PARFUM</h2>
        <p>Jl. A. Yani No. 123, Kota Banjarbaru</p>
        <p>Telp: 0812-3456-7890</p>
    </div>

    <div class="details">
        No. Nota: {{ $transaction->invoice_code }}<br>
        Tanggal : {{ $transaction->created_at->format('d/m/Y H:i') }}<br>
        Kasir   : Admin
    </div>

    <table>
        @foreach($transaction->details as $item)
        <tr class="item-row">
            <td colspan="3">{{ $item->product->name }}</td>
        </tr>
        <tr class="item-row">
            <td>{{ $item->quantity }} x {{ number_format($item->price) }}</td>
            <td style="text-align: right;">{{ number_format($item->quantity * $item->price) }}</td>
        </tr>
        @endforeach
        
        <tr><td colspan="2" style="border-bottom: 1px dashed #000; padding: 5px;"></td></tr>

        <tr class="item-row" style="font-size: 16px; font-weight: bold;">
            <td>TOTAL</td>
            <td style="text-align: right;">Rp {{ number_format($transaction->grand_total) }}</td>
        </tr>
    </table>

    <div class="footer">
        <p>Terima Kasih atas Kunjungan Anda</p>
        <p>Barang yang sudah dibeli tidak dapat ditukar</p>
    </div>

</body>
</html>