@extends('layout.conquer2')

@section('content')
<body>
<div class="container mt-4">
    <h2>Edit Warehouse</h2>
    <form method="POST" action="{{ route('warehouse.update', $warehouse->id) }}">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>Nama Warehouse</label>
            <input type="text" name="name_warehouse" class="form-control" value="{{ $warehouse->name }}" required>
        </div>
        <div class="form-group">
            <label>Address Warehouse</label>
            <input type="text" name="address_warehouse" class="form-control" value="{{ $warehouse->address }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('warehouse.index') }}" class="btn btn-warning">Cancel</a>
    </form>
</div>
</body>
@endsection
