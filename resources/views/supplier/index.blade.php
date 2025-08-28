@extends('layout.conquer2')

@section('content')
<div class="container mt-4">
    <h2>📋 Daftar Supplier</h2>
    <a href="{{ route('supplier.create') }}" class="btn btn-success mb-3">+ Tambah Supplier</a>

    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <table class="table table-bordered">
        <thead class="thead-light">
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @foreach($supplier as $s)
            <tr>
                <td>{{ $s->name }}</td>
                <td>{{ $s->email }}</td>
                <td>{{ $s->phone }}</td>
                <td>{{ $s->address }}</td>
                <td>
                    <a href="{{ route('supplier.show', $s->id) }}" class="btn btn-sm btn-info">Lihat</a>
                    <a href="{{ route('supplier.edit', $s->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('supplier.destroy', $s->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Yakin ingin menghapus supplier ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
</body>
</html>
@endsection
