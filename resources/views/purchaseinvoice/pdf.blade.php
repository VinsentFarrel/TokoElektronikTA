<!DOCTYPE html>
<html>
<head>
    <title>Nota Pembelian</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        h2 { text-align: center; }
    </style>
</head>
<body>
    <h2>Nota Pembelian</h2>

    <p><strong>Supplier:</strong> {{ $invoice->supplier->name ?? '-' }}</p>
    <p><strong>Tanggal:</strong> {{ $invoice->purchase_date }}</p>
    <p><strong>Total Harga:</strong> Rp {{ number_format($invoice->total_price, 0, ',', '.') }}</p>

    <h4>Daftar Produk</h4>
    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
                <th>Diterima</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $item)
            <tr>
                <td>{{ $item->name }}</td>
                <td>{{ $item->quantity }}</td>
                <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                <td>{{ $item->receive_quantity }} dari {{ $item->quantity }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2" class="text-end fw-bold">Total Harga</td>
                <td class="fw-bold text-success">
                    Rp {{ number_format($items->sum('subtotal'), 0, ',', '.') }}
                </td>
                <td></td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
