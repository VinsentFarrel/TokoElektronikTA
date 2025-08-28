@extends('layout.frontend') {{-- Pastikan layout frontend sudah ada --}}

@section('title', 'Produk Kami')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold"><i class="fa fa-box"></i> Produk Tersedia</h3>
    </div>

    {{-- Form Pencarian --}}
    <form method="GET" action="{{ route('frontend.search') }}" class="mb-4">
        <div class="input-group input-group-lg">
            <input type="text" class="form-control" name="search" placeholder="Cari produk..." value="{{ request('search') }}">
            <button class="btn btn-outline-secondary" type="submit"><i class="fa fa-search"></i></button>
        </div>
    </form>

    {{-- Daftar Produk --}}
    <div class="row">
        @forelse($product as $p)
        <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
            <div class="card shadow-sm h-100">
                <img src="{{ asset('storage/' . ($p->imageProduct->first()->file_image ?? 'no-image.jpg')) }}"
                     class="card-img-top mx-auto d-block mt-3"
                     style="height: 250px; width: 250px; object-fit: cover; border-radius: 10px;"
                     alt="Foto {{ $p->name }}">

                <div class="card-body px-4">
                    <h5 class="card-title fw-bold">{{ $p->name }}</h5>
                    <p class="text-muted mb-1">{{ $p->brand->name ?? '-' }}</p>
                    <span class="badge bg-primary mb-2">{{ $p->category->name ?? 'Tanpa Kategori' }}</span>
                    <p class="text-muted">{{ Str::limit($p->description, 80) }}</p>
                    <p class="text-success fw-bold fs-5">Rp {{ number_format($p->selling_price, 0, ',', '.') }}</p>
                    <small class="text-muted">Stok: {{ $p->stock }}</small>
                </div>

                <div class="card-footer bg-white border-0 d-flex justify-content-between px-4 pb-3">
                    <a href="{{ route('product.show', $p->id) }}" class="btn btn-outline-info btn-sm">
                        <i class="fa fa-eye"></i> Lihat
                    </a>
                    <a href="{{ route('frontend.addToCart', $p->id) }}" class="btn btn-outline-success btn-sm">
                        <i class="fa fa-cart-plus"></i> Keranjang
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center">
            <div class="alert alert-info">Produk tidak ditemukan.</div>
        </div>
        @endforelse
    </div>
</div>
@endsection
