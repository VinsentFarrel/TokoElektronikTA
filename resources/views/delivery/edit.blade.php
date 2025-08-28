@extends('layout.conquer2')

@section('content')
<div class="container mt-4">
    <form action="{{ route('delivery.update', $delivery->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-group">
            <label>Tanggal</label>
            <input type="datetime-local" name="delivery_date" value="{{ $delivery->delivery_date }}" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Jenis Nota</label>
            <select name="delivery_type" class="form-control" required>
                <option value="purchase" {{ $delivery->delivery_type == 'purchase' ? 'selected' : '' }}>Purchase</option>
                <option value="sale" {{ $delivery->delivery_type == 'sale' ? 'selected' : '' }}>Sale</option>
            </select>
        </div>
        <div class="form-group">
            <label>Kurir</label>
            <input type="text" name="courier_name" class="form-control" value="{{ $delivery->courier_name }}" required>
        </div>
        <div class="form-group">
            <label>Tracking Number</label>
            <input type="text" name="tracking_number" class="form-control" value="{{ $delivery->tracking_number }}" required>
        </div>
        <div class="form-group">
            <label>Status</label>
            <select name="delivery_status" class="form-control" required>
                <option value="pending" {{ $delivery->delivery_status == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="in_transit" {{ $delivery->delivery_status == 'in_transit' ? 'selected' : '' }}>In Transit</option>
                <option value="delivered" {{ $delivery->delivery_status == 'delivered' ? 'selected' : '' }}>Delivered</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('delivery.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
