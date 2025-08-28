@extends('layout.conquer2')

@section('content')
<body>
<div class="container mt-4">
    <h2>Edit Supplier</h2>
    <form method="POST" action="{{ route('supplier.update', $supplier->id) }}">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>Nama Supplier</label>
            <input type="text" name="name_supplier" class="form-control" value="{{ $supplier->name }}" required>
        </div>
        <div class="form-group">
            <label>Email Supplier</label>
            <input type="email" name="email_supplier" class="form-control" value="{{ $supplier->email }}" required>
        </div>
        <div class="form-group">
            <label>Telepon Supplier</label>
            <input type="text" name="phone_supplier" class="form-control" value="{{ $supplier->phone }}" required>
        </div>
        <div class="form-group">
            <label>Alamat Supplier</label>
            <textarea name="address_supplier" class="form-control" required>{{ $supplier->address }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('supplier.index') }}" class="btn btn-warning">Cancel</a>
    </form>
</div>
</body>
@endsection
