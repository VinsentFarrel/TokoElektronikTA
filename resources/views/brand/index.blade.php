@extends('layout.conquer2')

@section('content')
<div class="container-fluid mt-4 px-4">
    <h2 class="mb-4">📦 Daftar Brand</h2>
    @if(Auth::user()->role == 'admin')
        <a href="{{ route('brand.create') }}" class="btn btn-primary mb-3">+ Tambah Brand</a>
    @endif
    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="thead-dark">
            <tr>
                <th>#</th>
                <th>Nama Brand</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($brand as $index => $b)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $b->name }}</td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center">
                            <a href="{{ route('brand.show', $b->id) }}" class="btn btn-sm btn-info me-2">Lihat</a>
                            @if(Auth::user()->role == 'admin')
                                <form action="{{ route('brand.destroy', $b->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus brand ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">Belum ada data brand.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
