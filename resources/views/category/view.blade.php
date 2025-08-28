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
        .product-card {
            border: 1px solid black !important;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1); /* soft shadow */
            transition: box-shadow 0.3s ease;
        }

        .product-card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.2); /* hover effect */
        }
        
        .card-body {
            padding: 20px !important;
        }

        .card-footer {
            padding: 15px !important;
        }
    </style>
</head>
<body>
<div class="container mt-4">
    <h2>Produk pada kategori: <strong>{{ $category->name }}</strong></h2>
    <a href="{{ route('category.index') }}" class="btn btn-secondary mb-3">← Kembali ke Kategori</a>

    @if($category->product->count() > 0)
        <div class="row">
            @foreach($category->product as $product)
                <div class="col-md-4 mb-4">
                    <div class="card product-card h-100">
                        <img src="{{ asset('storage/' . ($product->imageProduct->first()->file_image ?? 'no-image.jpg')) }}"
                            class="card-img-top mx-auto d-block mt-3"
                            style="height: 250px; width: 250px; object-fit: cover; border-radius: 10px;"
                            alt="Foto {{ $product->name }}">
                        <div class="card-body px-4">
                            <h5 class="card-title fw-bold fs-5">{{ $product->name }}</h5>
                            <p class="text-muted fs-6 mb-1">{{ $product->brand->name ?? '-' }}</p>
                            <span class="badge badge-primary mb-2 fs-6">{{ $product->category->name ?? 'Kategori tidak ada' }}</span>
                            <p class="text-muted fs-6">{{ Str::limit($product->description, 80) }}</p>
                            <p class="text-success fw-bold fs-5 mb-0">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</p>
                            <small class="text-secondary fs-6">Stok: {{ $product->stock }}</small>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info">Tidak ada produk dalam kategori ini.</div>
    @endif
</div>
</body>
@endsection
