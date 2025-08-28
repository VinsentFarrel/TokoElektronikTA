@extends('layout.conquer2')

@section('content')
<div class="container mt-4">
    <h3>Tambah Serial Number untuk Produk: <strong>{{ $product->name }}</strong></h3>

    <form method="POST" action="{{ route('serial.store', $product->id) }}">
        @csrf

        <div class="form-group">
            <label for="serial_code">Kode Serial</label>
            <input type="text" name="serial_code" id="serial_code" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="warehouse_id">Gudang</label>
            <select name="warehouse_id" id="warehouse_id" class="form-control" required>
                <option value="">-- Pilih Gudang --</option>
                @foreach ($warehouses as $w)
                    <option value="{{ $w->id }}">{{ $w->name }}</option>
                @endforeach
            </select>
        </div>

        <input type="hidden" name="status" value="in_stock">

        <button type="submit" class="btn btn-primary">Simpan Serial Number</button>
        <a href="{{ route('product.show', $product->id) }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
