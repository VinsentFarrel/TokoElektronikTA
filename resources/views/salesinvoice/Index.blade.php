@extends('layout.conquer2')

@section('content')
<body>
<div class="container mt-4">
    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Total Harga</th>
                <th>Tanggal </th>
                <th>Jenis Pembayaran</th>
                <th>Status Pembayaran</th>
                <th>Bukti Pembayaran</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($invoices as $invoice)
            <tr>
                <td>#{{ $invoice->id }}</td>
                <td>{{ $invoice->user->name ?? '-' }}</td>
                <td>Rp {{ number_format($invoice->total_price, 0, ',', '.') }}</td>
                <td>{{ $invoice->created_at->format('d-m-Y') }}</td>
                <td>{{ ucfirst($invoice->payment_type) ?? '-' }}</td>
                <td>
                    <input type="checkbox" disabled {{ $invoice->payment_status ? 'checked' : '' }}>
                </td>
                <td>
                    @if ($invoice->payment && $invoice->payment->proof_payment)
                        <a href="{{ asset('storage/' . $invoice->payment->proof_payment) }}" target="_blank" class="btn btn-sm btn-success">Lihat Bukti</a>
                    @elseif ($invoice->payment_status == 0)
                        <a href="{{ route('cart.payment.form') }}" class="btn btn-sm btn-primary">Tambah Bukti</a>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('salesinvoice.show', $invoice->id) }}" class="btn btn-info btn-sm">Lihat</a>
                    <a href="{{ route('salesinvoice.pdf', $invoice->id) }}" class="btn btn-info btn-sm" target="_blank">PDF</a>
                    @if ($invoice->payment_status == 0)
                        <form action="{{ route('salesinvoice.cancel', $invoice->id) }}" method="POST" class="d-inline" style="display:inline-block" onsubmit="return confirm('Batalkan transaksi ini?')">
                            @csrf
                            @method('PUT')
                            <button class="btn btn-danger btn-sm">Cancel</button>
                        </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</body>
@endsection
