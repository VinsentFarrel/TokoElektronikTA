@extends('layout.conquer2')

@section('content')
<body>
<div class="container mt-4">
    <h2>Detail Nota Jual #{{ $invoice->id }}</h2>
    <div class="card mb-4">
        <div class="card-body">
            <p><strong>User:</strong> {{ $invoice->user->name ?? '-' }}</p>
            <p><strong>Jenis Pembayaran:</strong> {{ ucfirst($invoice->payment_type) }}</p>
            <p><strong>Status:</strong> <input type="checkbox" disabled {{ $invoice->payment_status ? 'checked' : '' }}></p>
        </div>
    </div>
    <h5>Item Penjualan</h5>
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
</div>
</body>
@endsection