@extends('layout.conquer2')

@section('content')
<body>
<div class="container mt-4">
    <h2>Detail Nota Pembelian</h2>
    <a href="{{ route('purchaseinvoice.index') }}" class="btn btn-secondary mb-3">← Kembali</a>

    <div class="card mb-4">
        <div class="card-body">
            <p><strong>Supplier:</strong> {{ $invoice->supplier->name ?? '-' }}</p>
            <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($invoice->purchase_date)->format('d-m-Y') }}</p>
            <p><strong>Total Harga:</strong> Rp {{ number_format($invoice->total_price, 0, ',', '.') }}</p>
        </div>
    </div>

    <h5>Daftar Produk</h5>
    <form method="POST" action="{{ route('purchaseinvoice.receive', $invoice->id) }}">
        @csrf
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nama Produk</th>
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
                        <td>
                            <input type="number"
                                name="received_products[{{ $item->products_id }}]"
                                class="form-control"
                                min="0"
                                max="{{ $item->sisa_receive }}"
                                placeholder="0">
                            <small class="text-muted">Sisa: {{ $item->sisa_receive }}</small>
                        </td>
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
        <button type="submit" class="btn btn-success">Update Status Penerimaan</button>
    </form>
</div>
</body>
@endsection
