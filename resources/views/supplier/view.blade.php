@extends('layout.conquer2')

@section('content')
<body>
<div class="container mt-4">
    <h2>Detail Supplier</h2>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $supplier->name }}</h5>
            <p class="card-text"><strong>Email:</strong> {{ $supplier->email }}</p>
            <p class="card-text"><strong>Telepon:</strong> {{ $supplier->phone }}</p>
            <p class="card-text"><strong>Alamat:</strong><br>{{ $supplier->address }}</p>
            <a href="{{ route('supplier.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
</body>
@endsection
