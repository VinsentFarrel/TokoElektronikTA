@extends('layout.conquer2')

@section('content')
    <style>
        .card-title {
            font-weight: bold;
            font-size: 24px;
        }
        .card-img-top {
            max-height: 400px;
            object-fit: contain;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <a href="{{ route('product.index') }}" class="btn btn-secondary mb-3">← Kembali ke Daftar Produk</a>
        
        <div class="card">
            <img src="{{ asset('storage/' . ($product->imageProduct->first()->file_image ?? 'no-image.jpg')) }}" class="card-img-top" alt="{{ $product->name }}">
            <div class="card-body">
                <h4 class="card-title">{{ $product->name }}</h4>
                <p class="card-text"><strong>Brand:</strong> {{ $product->brand->name ?? '-' }}</p>
                <p class="card-text"><strong>Kategori:</strong> {{ $product->category->name ?? '-' }}</p>
                <p class="card-text"><strong>Supplier:</strong> {{ $product->supplier->name ?? '-' }}</p>
                <p class="card-text"><strong>Deskripsi:</strong> {{ $product->description }}</p>
                <p class="card-text"><strong>Stok:</strong> {{ $product->stock }}</p>
                <p class="card-text"><strong>Harga Normal:</strong> Rp {{ number_format($product->normal_price, 0, ',', '.') }}</p>
                <p class="card-text"><strong>Diskon (%):</strong> {{ $product->discount_percentage }}%</p>
                <p class="card-text"><strong>Harga Jual (Setelah Diskon):</strong> Rp {{ number_format($product->selling_price, 0, ',', '.') }}</p>
                @if(Auth::user()->role == 'admin')
                    <p class="card-text"><strong>Harga Supplier:</strong> Rp {{ number_format($product->supplier_price, 0, ',', '.') }}</p>
                    <p class="card-text"><strong>Stok Masuk (Belum Diterima):</strong> {{ $product->incoming_stock_on_order }}</p>
                    <p class="card-text"><strong>Stok Keluar (Menunggu Pengiriman):</strong> {{ $product->outcoming_stock_on_order }}</p>
                @endif

                {{-- Button Edit hanya untuk admin --}}
                @if(Auth::user()->role == 'admin')
                    <a href="{{ route('product.edit', $product) }}" class="btn btn-primary">Edit Produk</a>
                @endif
            </div>
        </div>

        {{-- Tabel Serial Number hanya untuk admin --}}
        @if(Auth::user()->role == 'admin' || Auth::user()->role == 'karyawan')
        <div class="mt-5">
            @if(Auth::user()->role == 'admin')
                <a href="{{ route('serial.add', $product->id) }}" class="btn btn-success mt-2">+ Tambah Serial Number</a>
            @endif
                <h5>Daftar Serial Number</h5>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Kode Serial</th>
                            <th>Status</th>
                            <th>Gudang</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($serialNumbers as $serial)
                            <tr>
                                <td>{{ $serial->serial_code ?? $serial->code ?? '-' }}</td>
                                <td>{{ ucfirst($serial->status) }}</td>
                                <td>{{ $serial->warehouse->name ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3">Belum ada serial number untuk produk ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            <div class="d-flex justify-content-center">
                {{ $serialNumbers->links('vendor.pagination.bootstrap-4') }}
            </div>
        </div>
        @endif
    </div>
</body>
@endsection
