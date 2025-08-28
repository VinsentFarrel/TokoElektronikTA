@extends('layout.conquer2')

@section('title', 'Daftar Produk')

<style>
    .product-card {
        border: 1px solid black !important;
        border-radius: 10px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1); /* soft shadow */
        transition: box-shadow 0.3s ease;
        margin-bottom: 3rem;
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
    
    .switch {
        position: relative;
        display: inline-block;
        width: 40px;
        height: 22px;
    }

    .switch input { display: none; }

    .slider {
        position: absolute;
        cursor: pointer;
        top: 0; left: 0;
        right: 0; bottom: 0;
        background-color: #ccc;
        transition: .4s;
        border-radius: 22px;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 16px;
        width: 16px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
    }

    input:checked + .slider {
        background-color: #4CAF50;
    }

    input:checked + .slider:before {
        transform: translateX(18px);
    }

    .card-title{

    }
</style>

@section('content')
<div class="container-fluid">
    {{-- Tombol Tambah Produk hanya untuk admin --}}
    @if(Auth::user()->role == 'admin')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="{{ route('product.create') }}" class="btn btn-success btn-lg">
            <i class="fa fa-plus"></i> Tambah Produk
        </a>
    </div>
    @endif

    {{-- Form Cari --}}
    <form method="GET" action="{{ route('product.search') }}" class="mb-4">
        <div class="input-group input-group-lg">
            <input type="text" class="form-control" name="search" placeholder="Cari produk..." value="{{ $search ?? '' }}">
            <span class="input-group-btn">
                <button class="btn btn-info" type="submit">
                    <i class="fa fa-search"></i> Cari
                </button>
            </span>
        </div>
    </form>

    {{-- Grid Produk --}}
    <div class="row">
        @forelse ($product as $p)
        <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
            <div class="card product-card h-100">
                <img src="{{ asset('storage/' . ($p->imageProduct->first()->file_image ?? 'no-image.jpg')) }}"
                    class="card-img-top mx-auto d-block mt-3"
                    style="height: 250px; width: 250px; object-fit: cover; border-radius: 10px;"
                    alt="Foto {{ $p->name }}">

                <div class="card-body px-4">
                    {{-- tambahkan jarak agar informasi di card tidak mepet dengan border card --}}
                    <h5 class="card-title fw-bold fs-5">{{ $p->name }}</h5> 
                    <p class="text-muted fs-6 mb-1">{{ $p->brand->name ?? '-' }}</p>
                    <span class="badge badge-primary mb-2 fs-6">{{ $p->category->name ?? 'Kategori tidak ada' }}</span>
                    <p class="text-muted fs-6">{{ Str::limit($p->description, 80) }}</p>
                    <p class="text-success fw-bold fs-5 mb-0">Rp {{ number_format($p->selling_price, 0, ',', '.') }}</p>
                    <small class="text-secondary fs-6">Stok: {{ $p->stock }}</small>
                </div>

                <div class="card-footer bg-white border-0 d-flex justify-content-between px-4 pb-3">
                    <a href="{{ route('product.show', $p->id) }}" class="btn btn-sm btn-outline-info">
                        <i class="fa fa-eye"></i> Lihat
                    </a>

                    @if(Auth::user()->role == 'admin')
                        <a href="{{ route('product.edit', $p->id) }}" class="btn btn-sm btn-outline-warning">
                            <i class="fa fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('product.toggleActive', $p->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('PATCH')
                            <label>
                                <input type="checkbox" name="is_active" onchange="this.form.submit()" {{ $p->is_active ? 'checked' : '' }}>
                                Aktif
                            </label>
                        </form>
                        <form action="{{ route('product.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk ini?')" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="fa fa-trash"></i> Hapus
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info text-center fs-5">Belum ada produk yang tersedia.</div>
        </div>
        @endforelse
    </div>
    <div class="d-flex justify-content-center mt-4">
        {{ $product->withQueryString()->links() }}
    </div>
</div>
@endsection
