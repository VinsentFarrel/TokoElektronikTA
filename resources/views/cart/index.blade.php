// cart/index.blade.php
@extends('layout.conquer2')

@section('title', 'Keranjang Belanja')

<style>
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

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Keranjang Belanja</h2>

    <form method="GET" action="{{ route('cart.index') }}" class="mb-4">
        <div class="input-group input-group-lg">
            <input type="text" name="search" class="form-control" placeholder="Cari produk..." value="{{ request('search') }}">
            <span class="input-group-btn">
                <button class="btn btn-info" type="submit">
                    <i class="fa fa-search"></i> Cari
                </button>
            </span>
        </div>
    </form>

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

    {{-- Grid Produk --}}
    {{-- Grid Produk --}}
    @if(!empty($search))
        <div class="row">
            @forelse ($product as $p)
            <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                <div class="card product-card h-100">
                    <img src="{{ asset('storage/' . ($p->imageProduct->first()->file_image ?? 'no-image.jpg')) }}"
                        class="card-img-top mx-auto d-block mt-3"
                        style="height: 250px; width: 250px; object-fit: cover; border-radius: 10px;"
                        alt="Foto {{ $p->name }}">

                    <div class="card-body px-4">
                        <h5 class="card-title fw-bold fs-5">{{ $p->name }}</h5>
                        <p class="text-muted fs-6 mb-1">{{ $p->brand->name ?? '-' }}</p>
                        <span class="badge badge-primary mb-2 fs-6">{{ $p->category->name ?? 'Kategori tidak ada' }}</span>
                        <p class="text-muted fs-6">{{ Str::limit($p->description, 80) }}</p>
                        <p class="text-success fw-bold fs-5 mb-0">Rp {{ number_format($p->selling_price, 0, ',', '.') }}</p>
                        <small class="text-secondary fs-6">Stok: {{ $p->stock }}</small>

                        <form method="POST" action="{{ route('cart.add') }}" class="mt-3">
                            @csrf
                            <input type="hidden" name="id" value="{{ $p->id }}">
                            <input type="hidden" name="name" value="{{ $p->name }}">
                            <input type="hidden" name="price" value="{{ $p->selling_price }}">
                            <div class="input-group">
                                <input type="number" name="quantity" placeholder="0" min="0" class="form-control">
                                <button type="submit" class="btn btn-success">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="alert alert-info text-center fs-5">
                    Produk tidak ditemukan untuk pencarian: <strong>{{ $search }}</strong>
                </div>
            </div>
            @endforelse
        </div>
    @endif

    {{-- Informasi Penjualan --}}
    <hr>
    <h3 class="mt-4">Detail Keranjang</h3>
    @if(!empty($cart))
        <table class="table">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Jumlah</th>
                    <th>Harga Satuan</th>
                    <th>Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cart as $item)
                <tr>
                    <td>{{ $item['name'] }}</td>
                    <td>{{ $item['quantity'] }}</td>
                    <td>Rp{{ number_format($item['price']) }}</td>
                    <td>Rp{{ number_format($item['quantity'] * $item['price']) }}</td>
                    <td>
                        <form method="POST" action="{{ route('cart.delete', $item['id']) }}">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <p><strong>Total Belanja: </strong>Rp{{ number_format($total) }}</p>
        <form method="POST" action="{{ route('cart.checkout') }}">
            @csrf
            <label>Metode Pembayaran:</label>
            <select name="payment_method" class="form-control mb-2" required>
                @if(Auth::user()->role != 'pelanggan')
                    <option value="cash">Cash</option>
                @endif
                <option value="transfer">Transfer</option>
                <option value="debit">Debit</option>
                <option value="qris">QRIS</option>
            </select>
            <button class="btn btn-primary">Checkout</button>
        </form>
    @else
        <div class="alert alert-info">Keranjang kosong.</div>
    @endif
</div>
@endsection
