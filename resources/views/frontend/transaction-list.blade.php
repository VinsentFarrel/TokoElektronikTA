@extends('layouts.frontend')

@section('title', 'Riwayat Transaksi')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4"><i class="fa fa-file-invoice"></i> Riwayat Transaksi Anda</h3>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if ($invoices->count() > 0)
        <table class="table table-striped table-bordered">
            <thead class="thead-dark">
                <tr>
                    <th>ID Nota</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Status Pembayaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($invoices as $invoice)
                <tr>
                    <td>#{{ $invoice->id }}</td>
                    <td>{{ $invoice->date->format('d-m-Y H:i') }}</td>
                    <td>Rp {{ number_format($invoice->total_price, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge badge-{{ $invoice->payment_status ? 'success' : 'warning' }}">
                            {{ $invoice->payment_status ? 'Lunas' : 'Belum Dibayar' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('frontend.transactionDetail', $invoice->id) }}" class="btn btn-sm btn-info">
                            <i class="fa fa-eye"></i> Detail
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="alert alert-warning">Belum ada transaksi yang tercatat.</div>
    @endif
</div>
@endsection
