@extends('layout.frontend')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4"><i class="fa fa-shopping-cart"></i> Keranjang Belanja</h3>

    @if(session('cart') && count(session('cart')) > 0)
        <table class="table table-bordered">
            <thead class="thead-dark">
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp
                @foreach(session('cart') as $id => $item)
                    @php $subtotal = $item['price'] * $item['quantity']; $total += $subtotal; @endphp
                    <tr>
                        <td>{{ $item['name'] }}</td>
                        <td>Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                        <td>
                            <form action="{{ route('frontend.updateQuantity', $id) }}" method="POST" class="d-flex">
                                @csrf
                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="form-control w-50">
                                <button class="btn btn-sm btn-primary ml-2" type="submit">Ubah</button>
                            </form>
                        </td>
                        <td>Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                        <td>
                            <form action="{{ route('frontend.removeFromCart', $id) }}" method="POST" onsubmit="return confirm('Hapus item ini dari keranjang?')">
                                @csrf
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                <tr class="table-info">
                    <td colspan="3" class="text-right font-weight-bold">Total</td>
                    <td colspan="2" class="font-weight-bold">Rp {{ number_format($total, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <form action="{{ route('frontend.checkout') }}" method="POST">
            @csrf
            <button class="btn btn-success btn-lg float-right mt-3">
                <i class="fa fa-check-circle"></i> Checkout
            </button>
        </form>
    @else
        <div class="alert alert-warning text-center fs-5">Keranjang belanja kosong.</div>
    @endif
</div>
@endsection
