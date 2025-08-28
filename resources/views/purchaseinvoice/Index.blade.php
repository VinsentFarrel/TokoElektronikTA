@extends('layout.conquer2')

@section('content')
<div class="container">
    <h2>Daftar Nota Pembelian</h2>
    <a href="{{ route('purchaseinvoice.create') }}" class="btn btn-primary mb-3">+ Tambah Nota Beli</a>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Supplier</th>
                <th>Tanggal</th>
                <th>Total Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($invoices as $invoice)
                <tr>
                    <td>#{{ $invoice->id }}</td>
                    <td>{{ $invoice->supplier->name ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($invoice->purchase_date)->format('d-m-Y') }}</td>
                    <td>Rp {{ number_format($invoice->total_price, 0, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('purchaseinvoice.show', $invoice->id) }}" class="btn btn-info btn-sm">Lihat</a>
                        <a href="{{ route('purchaseinvoice.pdf', $invoice->id) }}" class="btn btn-info btn-sm" target="_blank">PDF</a>
                        
                        @if($invoice->can_cancel)
                            <form action="{{ route('purchaseinvoice.cancel', $invoice->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Yakin ingin membatalkan nota ini?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Cancel</button>
                            </form>
                        @endif
                    </td>                    
                </tr>
            @empty
                <tr>
                    <td colspan="5">Belum ada nota pembelian.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
</body>
</html>
@endsection
