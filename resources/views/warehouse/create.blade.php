@extends('layout.conquer2')

@section('content')
<body>
<div class="container mt-4">
    <h2>Tambah Warehouse Baru</h2>
    <form method="POST" action="{{ route('warehouse.store') }}">
        @csrf
        <div class="form-group">
            <label for="WarehouseName">Nama Warehouse</label>
            <input type="text" class="form-control" id="WarehouseName" name="name_warehouse"
                   placeholder="Enter Name of Warehouse" value="{{ old('name_warehouse') }}">
            <small class="form-text text-muted">Please write down the name of the warehouse here.</small>
        </div>
        <div class="form-group">
            <label for="WarehouseAddress">Alamat Warehouse</label>
            <input type="text" class="form-control" id="WarehouseAddress" name="address_warehouse"
                   placeholder="Enter Address of Warehouse" value="{{ old('address_warehouse') }}">
            <small class="form-text text-muted">Please write down the address of the warehouse here.</small>
        </div>
        <button type="submit" class="btn btn-success">Submit</button>
        <a href="{{ route('warehouse.index') }}" class="btn btn-warning">Cancel</a>
    </form>
</div>
</body>
@endsection
