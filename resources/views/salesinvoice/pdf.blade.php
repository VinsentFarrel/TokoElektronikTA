<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Nota Jual #{{ $invoice->id }}</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }
        .header {
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #333;
            padding: 6px 10px;
            text-align: left;
        }
        th {
            background-color: #eee;
        }
    </style>
</head>
<body>
    <h2>Nota Penjualan #{{ $invoice->id }}</h2>
    <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($invoice->created_at)->translatedFormat('d F Y') }}</p>
    <p><strong>User:</strong> {{ $invoice->user->name ?? '-' }}</p>
    <p><strong>Jenis Pembayaran:</strong> {{ ucfirst($invoice->payment_type) }}</p>
    <p><strong>Status:</strong> {{ $invoice->payment_status ? 'Lunas' : 'Belum Lunas' }}</p>

    <h4>Item Penjualan</h4>
    <table class="table table-bordered">
        <thead>
        <tr>
            <th>Produk</th>
            <th>Serial</th>
            <th>Harga</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($items as $item)
            <tr>
                <td>{{ $item->name }}</td>
                <td>{{ $item->serial_code }}</td>
                <td>Rp {{ number_format($item->price_transaction, 0, ',', '.') }}</td>
            </tr>
        @endforeach
        <tr>
            <td colspan="2" class="text-end fw-bold">Total Harga</td>
            <td class="fw-bold text-success">
                Rp {{ number_format($items->sum('price_transaction'), 0, ',', '.') }}
            </td>
        </tr>
        </tbody>
    </table>
</body>
</html>
