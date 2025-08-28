@extends('layout.conquer2')

@section('content')
<style>
    .card-title {
        font-weight: bold;
        font-size: 24px;
    }
    .card-img-top {
        max-height: 400px;
        object-fit: contain;
    }
</style>
</head>
<body>
    <div class="container mt-4">
        <a href="{{ route('warehouse.index') }}" class="btn btn-secondary mb-3">← Kembali ke Daftar Warehouse</a>
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">{{ $warehouse->name }}</h4>
                <p class="card-text"><strong>Address:</strong> {{ $warehouse->address}}</p>
                <a href="{{ route('warehouse.edit', $warehouse) }}" class="btn btn-primary">Edit Warehouse</a>
            </div>
        </div>
        {{-- Tambahkan bagian serial number di bawah card --}}
        <div class="mt-5">
            <h5>Daftar Serial Number</h5>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>Kode Serial</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($serialNumbers as $serial)
                    <tr>
                        <td>{{ $serial->product->name ?? '-' }}</td>
                        <td>{{ $serial->serial_code ?? '-' }}</td>
                        <td>{{ ucfirst($serial->status) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3">Belum ada serial number untuk warehouse ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Tambahkan pagination --}}
            <div class="d-flex justify-content-center">
                {{ $serialNumbers->links('vendor.pagination.bootstrap-4') }}
            </div>
        </div>
    </div>
</body>
@endsection
