@extends('layout.conquer2')

@section('title', 'Upload Bukti Pembayaran')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Upload Bukti Pembayaran</h2>

    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-warning">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('cart.payment.upload') }}" enctype="multipart/form-data">
        @csrf

        @if ($payment_type === 'cash')

            <div class="mb-3">
                <label for="total" class="form-label">Total Pembayaran</label>
                <input type="text" name="total_display" class="form-control" value="Rp{{ number_format($total ?? 0, 0, ',', '.') }}" readonly>
            </div>

            <div class="mb-3">
                <label for="cash_bayar" class="form-label">Cash Bayar</label>
                <input type="number" name="cash_bayar" id="cash_bayar" class="form-control @error('cash_bayar') is-invalid @enderror" required>
                @error('cash_bayar')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="cash_kembalian" class="form-label">Cash Kembalian</label>
                <input type="number" name="cash_kembalian" id="cash_kembalian" class="form-control" readonly>
            </div>
        @else
            <div class="mb-3">
                <label for="bank" class="form-label">Nama Bank</label>
                <input type="text" name="bank" id="bank" class="form-control @error('bank') is-invalid @enderror" required>
                @error('bank')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="account_name" class="form-label">Nama Pemilik Rekening</label>
                <input type="text" name="account_name" id="account_name" class="form-control @error('account_name') is-invalid @enderror" required>
                @error('account_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="total" class="form-label">Total Pembayaran</label>
                <input type="text" name="total_display" class="form-control" value="Rp{{ number_format($total ?? 0, 0, ',', '.') }}" readonly>
            </div>

            <div class="mb-3">
                <label for="proof" class="form-label">Upload Bukti Transfer (JPG/PNG)</label>
                <input type="file" name="proof" id="proof" class="form-control @error('proof') is-invalid @enderror" required>
                @error('proof')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        @endif

        <button type="submit" class="btn btn-primary">Upload</button>
        <a href="{{ route('salesinvoice.index') }}" class="btn btn-warning">Cancel</a>
    </form>
    @if ($payment_type === 'cash')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const bayarInput = document.getElementById('cash_bayar');
            const kembalianInput = document.getElementById('cash_kembalian');
            const total = {{ $total ?? 0 }};

            bayarInput.addEventListener('input', function () {
                const bayar = parseInt(bayarInput.value) || 0;
                const kembalian = bayar - total;
                kembalianInput.value = kembalian >= 0 ? kembalian : 0;
            });
        });
    </script>
    @endif
</div>
@endsection
