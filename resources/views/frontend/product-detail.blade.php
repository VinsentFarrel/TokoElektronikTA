@extends('layouts.frontend')

@section('title', $product->name)

@section('content')
<div class="container mt-4">
    <a href="{{ route('frontend.index') }}" class="btn btn-secondary mb-3">← Kembali ke Daftar Produk</a>

    <div class="card mb-4">
        <img src="{{ asset('storage/' . ($product->imageProduct->first()->file_image ?? 'no-image.jpg')) }}"
             class="card-img-top mx-auto d-block" style="max-height: 400px; object-fit: contain;" alt="{{ $product->name }}">

        <div class="card-body">
            <h4 class="card-title">{{ $product->name }}</h4>
            <p><strong>Brand:</strong> {{ $product->brand->name ?? '-' }}</p>
            <p><strong>Kategori:</strong> {{ $product->category->name ?? '-' }}</p>
            <p><strong>Supplier:</strong> {{ $product->supplier->name ?? '-' }}</p>
            <p><strong>Deskripsi:</strong> {{ $product->description }}</p>
            <p><strong>Stok:</strong> {{ $product->stock }}</p>
            <p><strong>Harga Normal:</strong> Rp {{ number_format($product->normal_price, 0, ',', '.') }}</p>
            <p><strong>Diskon:</strong> {{ $product->discount_percentage }}%</p>
            <p><strong>Harga Jual:</strong> <span class="text-success fw-bold">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</span></p>

            <form action="{{ route('frontend.addToCart', $product->id) }}" method="GET" class="mt-3">
                <button class="btn btn-success btn-lg">
                    <i class="fa fa-cart-plus"></i> Tambah ke Keranjang
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
