@extends('layout.conquer2')

@section('content')
<div class="container-fluid mt-4 px-4">
    <h2 class="mb-4">📦 Daftar Warehouse</h2>

    <a href="{{ route('warehouse.create') }}" class="btn btn-primary mb-3">+ Tambah Warehouse</a>

    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="thead-dark">
                <tr>
                    <th>#</th>
                    <th>Nama Warehouse</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($warehouse as $index => $w)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $w->name }}</td>
                    <td>{{ $w->address }}</td>
                    <td>
                        <a href="{{ route('warehouse.show', $w->id) }}" class="btn btn-sm btn-info me-2">Lihat</a>
                        <a href="{{ route('warehouse.edit', $w->id) }}" class="btn btn-primary">Edit</a>
                        <form action="{{ route('warehouse.destroy', $w->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Yakin ingin menghapus warehouse ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">Tidak ada data warehouse.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
