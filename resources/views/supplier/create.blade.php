@extends('layout.conquer2')

@section('content')
<body>
<div class="container mt-4">
    <h2>Tambah Supplier</h2>
    <form method="POST" action="{{ route('supplier.store') }}">
        @csrf
        <div class="form-group">
            <label>Nama Supplier</label>
            <input type="text" name="name_supplier" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Email Supplier</label>
            <input type="email" name="email_supplier" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Telepon Supplier</label>
            <input type="text" name="phone_supplier" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Alamat Supplier</label>
            <textarea name="address_supplier" class="form-control" required></textarea>
        </div>
        <button type="submit" class="btn btn-success">Submit</button>
        <a href="{{ route('supplier.index') }}" class="btn btn-warning">Cancel</a>
    </form>
</div>
</body>
@endsection
