@extends('layout.conquer2')

@section('content')
<div class="container">
    <h4>Data Penjualan per Bulan</h4>

    <form action="{{ route('monthlystock.index') }}" method="GET" class="form-inline mb-3">
        <label for="products_id" class="mr-2">Pilih Produk:</label>
        <select name="products_id" class="form-control mr-2" required>
            @foreach($products as $p)
                <option value="{{ $p->id }}" {{ isset($selectedProduct) && $selectedProduct->id == $p->id ? 'selected' : '' }}>
                    {{ $p->name }}
                </option>
            @endforeach
        </select>
        <button class="btn btn-primary">Tampilkan</button>
    </form>

    @isset($data)
        <h5>Data Penjualan: {{ $selectedProduct->name }}</h5>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Bulan</th>
                    <th>Total Penjualan (Qty)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $row)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($row->month)->translatedFormat('F Y') }}</td>
                        <td>{{ $row->quantity }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2">Tidak ada data penjualan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @endisset
</div>
@endsection
